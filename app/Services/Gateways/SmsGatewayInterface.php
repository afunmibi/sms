<?php

namespace App\Services\Gateways;

interface SmsGatewayInterface
{
    /**
     * Send SMS message
     */
    public function send(string $recipient, string $message, array $options = []): array;

    /**
     * Get delivery status
     */
    public function getStatus(string $messageId): array;

    /**
     * Validate webhook signature
     */
    public function validateSignature(array $payload, string $signature): bool;

    /**
     * Get gateway name
     */
    public function getName(): string;

    /**
     * Check if gateway is configured
     */
    public function isConfigured(): bool;
}
