<?php

namespace App\Services;

use App\Events\SmsSent;
use App\Jobs\SendSmsJob;
use App\Models\SmsMessage;
use App\Models\SmsTemplate;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SmsService
{
    protected GatewayManager $gatewayManager;
    protected TemplateParser $templateParser;
    protected CreditManager $creditManager;

    public function __construct(
        GatewayManager $gatewayManager,
        TemplateParser $templateParser,
        CreditManager $creditManager
    ) {
        $this->gatewayManager = $gatewayManager;
        $this->templateParser = $templateParser;
        $this->creditManager = $creditManager;
    }

    /**
     * Send single SMS
     */
    public function sendSingleSms(User $user, string $recipient, string $message, ?string $senderId = null, ?array $metadata = []): SmsMessage
    {
        $recipient = $this->formatPhoneNumber($recipient);
        
        $this->validatePhoneNumber($recipient);
        
        $segments = $this->calculateSegments($message);
        $cost = $this->calculateCost($segments);

        if (!$user->hasSufficientCredits($cost)) {
            throw new \Exception('Insufficient credits. Required: ' . $cost . ', Available: ' . $user->sms_credits);
        }

        $message = SmsMessage::create([
            'user_id' => $user->id,
            'recipient' => $recipient,
            'sender_id' => $senderId ?? config('sms.default_sender_id'),
            'message' => $message,
            'status' => 'pending',
            'gateway' => config('sms.default_gateway'),
            'segments' => $segments,
            'cost' => $cost,
            'metadata' => $metadata,
        ]);

        // Deduct credits immediately
        $this->creditManager->deductCredits($user, $cost, $message->id);

        // Dispatch job for async processing
        SendSmsJob::dispatch($message);

        return $message;
    }

    /**
     * Send bulk SMS
     */
    public function sendBulkSms(User $user, array $recipients, string $message, ?string $senderId = null): array
    {
        $messages = [];
        
        DB::transaction(function () use ($user, $recipients, $message, $senderId, &$messages) {
            foreach ($recipients as $recipient) {
                try {
                    $messages[] = $this->sendSingleSms($user, $recipient, $message, $senderId);
                } catch (\Exception $e) {
                    // Log failed messages but continue with others
                    $messages[] = [
                        'recipient' => $recipient,
                        'success' => false,
                        'error' => $e->getMessage(),
                    ];
                }
            }
        });

        return $messages;
    }

    /**
     * Send SMS using template
     */
    public function sendTemplateSms(
        User $user, 
        string $recipient, 
        SmsTemplate $template, 
        array $variables = [],
        ?string $senderId = null
    ): SmsMessage {
        $message = $this->templateParser->parse($template->content, $variables);
        return $this->sendSingleSms($user, $recipient, $message, $senderId);
    }

    /**
     * Schedule SMS for later delivery
     */
    public function scheduleSms(
        User $user,
        string $recipient,
        string $message,
        \Carbon\Carbon $scheduledAt,
        ?string $senderId = null,
        ?array $metadata = []
    ): SmsMessage {
        $recipient = $this->formatPhoneNumber($recipient);
        
        $this->validatePhoneNumber($recipient);
        
        $segments = $this->calculateSegments($message);
        $cost = $this->calculateCost($segments);

        if (!$user->hasSufficientCredits($cost)) {
            throw new \Exception('Insufficient credits');
        }

        $smsMessage = SmsMessage::create([
            'user_id' => $user->id,
            'recipient' => $recipient,
            'sender_id' => $senderId ?? config('sms.default_sender_id'),
            'message' => $message,
            'status' => 'pending',
            'gateway' => config('sms.default_gateway'),
            'scheduled_at' => $scheduledAt,
            'segments' => $segments,
            'cost' => $cost,
            'metadata' => $metadata,
        ]);

        $this->creditManager->deductCredits($user, $cost, $smsMessage->id);

        return $smsMessage;
    }

    /**
     * Format phone number to international format
     */
    public function formatPhoneNumber(string $phoneNumber): string
    {
        // Remove all non-numeric characters
        $cleaned = preg_replace('/[^0-9]/', '', $phoneNumber);
        
        // Add country code if missing (assuming default country)
        if (strlen($cleaned) === 10) {
            $cleaned = config('sms.default_country_code', '1') . $cleaned;
        }
        
        return $cleaned;
    }

    /**
     * Validate phone number format
     */
    public function validatePhoneNumber(string $phoneNumber): bool
    {
        if (!preg_match('/^\+?[1-9]\d{6,14}$/', $phoneNumber)) {
            throw new \Exception('Invalid phone number format');
        }
        
        return true;
    }

    /**
     * Calculate message segments based on content
     */
    public function calculateSegments(string $message): int
    {
        $length = strlen($message);
        $isUnicode = !$this->isGsm7Compatible($message);
        
        if ($isUnicode) {
            // Unicode SMS (70 characters per segment)
            return (int) ceil($length / 70);
        }
        
        // GSM 7-bit SMS (160 characters per segment)
        return (int) ceil($length / 160);
    }

    /**
     * Check if message is GSM 7-bit compatible
     */
    public function isGsm7Compatible(string $message): bool
    {
        $gsm7Chars = '@£$¥èéùìòÇ\nØø\rÅåΔ_ΦΓΛΩΠΨΣΘΞÆæßÉ!"#%&\'()*+,-./0123456789:;<=>?¡ABCDEFGHIJKLMNOPQRSTUVWXYZÄÖÑÜ§¿abcdefghijklmnopqrstuvwxyzäöñüà';
        
        return ctype_alnum(str_replace($gsm7Chars, '', $message)) === false && 
               preg_match('/^[' . preg_quote($gsm7Chars, '/') . ']*$/', $message);
    }

    /**
     * Calculate cost based on segments
     */
    public function calculateCost(int $segments): float
    {
        return $segments * config('sms.cost_per_segment', 0.01);
    }

    /**
     * Process SMS sending via gateway
     */
    public function processSms(SmsMessage $message): bool
    {
        try {
            $gateway = $this->gatewayManager->getGateway($message->gateway);
            $result = $gateway->send($message->recipient, $message->message, [
                'sender_id' => $message->sender_id,
            ]);

            $message->update([
                'status' => 'sent',
                'sent_at' => now(),
                'gateway_message_id' => $result['message_id'] ?? null,
            ]);

            event(new SmsSent($message));

            return true;
        } catch (\Exception $e) {
            $message->update([
                'status' => 'failed',
                'failed_at' => now(),
                'error_message' => $e->getMessage(),
            ]);

            // Refund credits
            $this->creditManager->refundCredits($message->user, $message->cost, $message->id);

            return false;
        }
    }
}
