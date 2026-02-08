<?php

namespace App\Services\Gateways;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class VonageGateway implements SmsGatewayInterface
{
    protected string $apiKey;
    protected string $apiSecret;
    protected string $from;

    public function __construct(array $config)
    {
        $this->apiKey = $config['api_key'] ?? '';
        $this->apiSecret = $config['api_secret'] ?? '';
        $this->from = $config['from'] ?? '';
    }

    public function send(string $recipient, string $message, array $options = []): array
    {
        $url = "https://rest.nexmo.com/sms/json";
        
        $response = Http::post($url, [
            'api_key' => $this->apiKey,
            'api_secret' => $this->apiSecret,
            'to' => $recipient,
            'from' => $options['sender_id'] ?? $this->from,
            'text' => $message,
        ]);

        $data = $response->json();

        if ($data['messages'][0]['status'] !== 0) {
            $error = $data['messages'][0]['error-text'] ?? 'Vonage API error';
            Log::error('Vonage SMS failed', ['error' => $error]);
            throw new \Exception($error);
        }

        return [
            'message_id' => $data['messages'][0]['message-id'],
            'status' => $data['messages'][0]['status'],
            'recipient' => $recipient,
        ];
    }

    public function getStatus(string $messageId): array
    {
        $url = "https://rest.nexmo.com/search/mt/{$messageId}";
        
        $response = Http::get($url, [
            'api_key' => $this->apiKey,
            'api_secret' => $this->apiSecret,
        ]);

        return $response->json();
    }

    public function validateSignature(array $payload, string $signature): bool
    {
        return true;
    }

    public function getName(): string
    {
        return 'vonage';
    }

    public function isConfigured(): bool
    {
        return !empty($this->apiKey) && !empty($this->apiSecret);
    }
}
