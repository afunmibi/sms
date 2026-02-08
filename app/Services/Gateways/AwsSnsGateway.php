<?php

namespace App\Services\Gateways;

use Aws\Sns\SnsClient;
use Aws\Exception\AwsException;
use Illuminate\Support\Facades\Log;

class AwsSnsGateway implements SmsGatewayInterface
{
    protected string $region;
    protected string $key;
    protected string $secret;
    protected string $from;
    protected ?SnsClient $client = null;

    public function __construct(array $config)
    {
        $this->region = $config['region'] ?? '';
        $this->key = $config['key'] ?? '';
        $this->secret = $config['secret'] ?? '';
        $this->from = $config['from'] ?? '';
    }

    protected function getClient(): SnsClient
    {
        if ($this->client === null) {
            $this->client = new SnsClient([
                'region' => $this->region,
                'version' => '2010-03-31',
                'credentials' => [
                    'key' => $this->key,
                    'secret' => $this->secret,
                ],
            ]);
        }
        
        return $this->client;
    }

    public function send(string $recipient, string $message, array $options = []): array
    {
        try {
            $result = $this->getClient()->publish([
                'Message' => $message,
                'PhoneNumber' => $recipient,
                'SenderID' => $options['sender_id'] ?? $this->from,
            ]);

            return [
                'message_id' => $result['MessageId'],
                'status' => 'sent',
                'recipient' => $recipient,
            ];
        } catch (AwsException $e) {
            Log::error('AWS SNS SMS failed', ['error' => $e->getMessage()]);
            throw new \Exception($e->getMessage());
        }
    }

    public function getStatus(string $messageId): array
    {
        // AWS SNS doesn't provide message status lookup
        return ['status' => 'unknown'];
    }

    public function validateSignature(array $payload, string $signature): bool
    {
        return true;
    }

    public function getName(): string
    {
        return 'aws_sns';
    }

    public function isConfigured(): bool
    {
        return !empty($this->region) && !empty($this->key) && !empty($this->secret);
    }
}
