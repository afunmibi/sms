<?php

namespace App\Services\Gateways;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TwilioGateway implements SmsGatewayInterface
{
    protected string $sid;
    protected string $token;
    protected string $from;

    public function __construct(array $config)
    {
        $this->sid = $config['sid'] ?? '';
        $this->token = $config['token'] ?? '';
        $this->from = $config['from'] ?? '';
    }

    public function send(string $recipient, string $message, array $options = []): array
    {
        $url = "https://api.twilio.com/2010-04-01/Accounts/{$this->sid}/Messages.json";
        
        $response = Http::withBasicAuth($this->sid, $this->token)
            ->post($url, [
                'To' => $recipient,
                'From' => $options['sender_id'] ?? $this->from,
                'Body' => $message,
            ]);

        if ($response->failed()) {
            $error = $response->json();
            Log::error('Twilio SMS failed', ['error' => $error]);
            throw new \Exception($error['message'] ?? 'Twilio API error');
        }

        return [
            'message_id' => $response->json('sid'),
            'status' => $response->json('status'),
            'recipient' => $recipient,
        ];
    }

    public function getStatus(string $messageId): array
    {
        $url = "https://api.twilio.com/2010-04-01/Accounts/{$this->sid}/Messages/{$messageId}.json";
        
        $response = Http::withBasicAuth($this->sid, $this->token)
            ->get($url);

        return $response->json();
    }

    public function validateSignature(array $payload, string $signature): bool
    {
        // Twilio validation would be implemented here
        // This typically involves validating the signature against the URL
        return true;
    }

    public function getName(): string
    {
        return 'twilio';
    }

    public function isConfigured(): bool
    {
        return !empty($this->sid) && !empty($this->token);
    }
}
