<?php

namespace App\Services;

use App\Models\SmsMessage;
use App\Models\SmsWebhook;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WebhookHandler
{
    protected GatewayManager $gatewayManager;

    public function __construct(GatewayManager $gatewayManager)
    {
        $this->gatewayManager = $gatewayManager;
    }

    /**
     * Process incoming webhook from SMS gateway
     */
    public function handle(string $gateway, string $eventType, array $payload): SmsWebhook
    {
        // Store webhook for audit trail
        $webhook = SmsWebhook::create([
            'gateway' => $gateway,
            'event_type' => $eventType,
            'payload' => $payload,
            'processed' => false,
        ]);

        try {
            DB::transaction(function () use ($gateway, $eventType, $payload, $webhook) {
                switch ($gateway) {
                    case 'twilio':
                        $this->handleTwilioWebhook($eventType, $payload);
                        break;
                    case 'vonage':
                        $this->handleVonageWebhook($eventType, $payload);
                        break;
                    case 'aws_sns':
                        $this->handleAwsSnsWebhook($eventType, $payload);
                        break;
                    default:
                        Log::warning("Unknown gateway webhook: {$gateway}");
                }
            });

            $webhook->markAsProcessed();
            
        } catch (\Exception $e) {
            Log::error("Webhook processing failed", [
                'webhook_id' => $webhook->id,
                'gateway' => $gateway,
                'error' => $e->getMessage(),
            ]);
        }

        return $webhook;
    }

    /**
     * Handle Twilio webhook
     */
    protected function handleTwilioWebhook(string $eventType, array $payload): void
    {
        $messageSid = $payload['MessageSid'] ?? null;
        
        if (!$messageSid) {
            return;
        }

        $message = SmsMessage::where('gateway_message_id', $messageSid)->first();
        
        if (!$message) {
            Log::warning("Twilio webhook: Message not found", ['message_sid' => $messageSid]);
            return;
        }

        switch ($eventType) {
            case 'delivered':
                $message->update([
                    'status' => 'delivered',
                    'delivered_at' => now(),
                ]);
                break;
                
            case 'failed':
                $message->update([
                    'status' => 'failed',
                    'failed_at' => now(),
                    'error_message' => $payload['ErrorMessage'] ?? null,
                ]);
                break;
                
            case 'sent':
                $message->update([
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);
                break;
        }
    }

    /**
     * Handle Vonage webhook
     */
    protected function handleVonageWebhook(string $eventType, array $payload): void
    {
        $messageId = $payload['message-id'] ?? null;
        
        if (!$messageId) {
            return;
        }

        $message = SmsMessage::where('gateway_message_id', $messageId)->first();
        
        if (!$message) {
            return;
        }

        $status = $payload['status'] ?? '';
        
        switch ($status) {
            case 'delivered':
                $message->update([
                    'status' => 'delivered',
                    'delivered_at' => now(),
                ]);
                break;
                
            case 'failed':
            case 'rejected':
                $message->update([
                    'status' => $status,
                    'failed_at' => now(),
                    'error_message' => $payload['error-text'] ?? null,
                ]);
                break;
        }
    }

    /**
     * Handle AWS SNS webhook
     */
    protected function handleAwsSnsWebhook(string $eventType, array $payload): void
    {
        $messageId = $payload['MessageId'] ?? null;
        
        if (!$messageId) {
            return;
        }

        // AWS SNS status mapping
        $status = match ($payload['EventType'] ?? '') {
            'Delivery' => 'delivered',
            'Failure' => 'failed',
            'Bounce' => 'failed',
            'Complaint' => 'rejected',
            default => 'sent',
        };

        // Find message by metadata
        $message = SmsMessage::whereJsonContains('metadata', ['aws_message_id' => $messageId])->first();
        
        if ($message) {
            $updateData = ['status' => $status];
            
            if ($status === 'delivered') {
                $updateData['delivered_at'] = now();
            } elseif ($status === 'failed') {
                $updateData['failed_at'] = now();
                $updateData['error_message'] = $payload['DeliveryReason'] ?? null;
            }
            
            $message->update($updateData);
        }
    }

    /**
     * Validate webhook signature
     */
    public function validateSignature(string $gateway, array $payload, string $signature): bool
    {
        $gatewayInstance = $this->gatewayManager->getGateway($gateway);
        return $gatewayInstance->validateSignature($payload, $signature);
    }
}
