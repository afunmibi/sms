<?php

namespace App\Services;

use App\Services\Gateways\TwilioGateway;
use App\Services\Gateways\VonageGateway;
use App\Services\Gateways\AwsSnsGateway;
use Illuminate\Support\Manager;

class GatewayManager extends Manager
{
    /**
     * Get the default driver name
     */
    public function getDefaultDriver(): string
    {
        return config('sms.default_gateway', 'twilio');
    }

    /**
     * Create Twilio driver
     */
    protected function createTwilioDriver(): TwilioGateway
    {
        return new TwilioGateway([
            'sid' => config('sms.gateways.twilio.sid'),
            'token' => config('sms.gateways.twilio.token'),
            'from' => config('sms.gateways.twilio.from'),
        ]);
    }

    /**
     * Create Vonage driver
     */
    protected function createVonageDriver(): VonageGateway
    {
        return new VonageGateway([
            'api_key' => config('sms.gateways.vonage.api_key'),
            'api_secret' => config('sms.gateways.vonage.api_secret'),
            'from' => config('sms.gateways.vonage.from'),
        ]);
    }

    /**
     * Create AWS SNS driver
     */
    protected function createAwsSnsDriver(): AwsSnsGateway
    {
        return new AwsSnsGateway([
            'region' => config('sms.gateways.aws_sns.region'),
            'key' => config('sms.gateways.aws_sns.key'),
            'secret' => config('sms.gateways.aws_sns.secret'),
            'from' => config('sms.gateways.aws_sns.from'),
        ]);
    }

    /**
     * Get available gateways
     */
    public function getAvailableGateways(): array
    {
        return [
            'twilio' => TwilioGateway::class,
            'vonage' => VonageGateway::class,
            'aws_sns' => AwsSnsGateway::class,
        ];
    }

    /**
     * Check if gateway is configured
     */
    public function isGatewayConfigured(string $gateway): bool
    {
        $config = config("sms.gateways.{$gateway}");
        
        if (!$config) {
            return false;
        }
        
        return !empty($config['api_key']) || !empty($config['sid']);
    }

    /**
     * Get fallback gateway
     */
    public function getFallbackGateway(): ?string
    {
        return config('sms.fallback_gateway');
    }

    /**
     * Send with fallback gateway
     */
    public function sendWithFallback(string $recipient, string $message, array $options = []): ?array
    {
        $primaryGateway = $this->getDefaultDriver();
        $fallbackGateway = $this->getFallbackGateway();

        try {
            return $this->driver($primaryGateway)->send($recipient, $message, $options);
        } catch (\Exception $e) {
            if ($fallbackGateway && $fallbackGateway !== $primaryGateway) {
                try {
                    return $this->driver($fallbackGateway)->send($recipient, $message, $options);
                } catch (\Exception $e) {
                    \Log::error("SMS fallback gateway failed: " . $e->getMessage());
                    return null;
                }
            }
            
            throw $e;
        }
    }
}
