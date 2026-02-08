<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\WebhookHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    protected WebhookHandler $webhookHandler;

    public function __construct(WebhookHandler $webhookHandler)
    {
        $this->webhookHandler = $webhookHandler;
    }

    /**
     * Handle Twilio webhook
     */
    public function handleTwilio(Request $request): JsonResponse
    {
        $eventType = $this->determineTwilioEventType($request);
        
        Log::info('Twilio webhook received', ['event' => $eventType]);
        
        // Validate signature
        $signature = $request->header('X-Twilio-Signature') ?? '';
        if (!$this->webhookHandler->validateSignature('twilio', $request->all(), $signature)) {
            return response()->json(['error' => 'Invalid signature'], 401);
        }
        
        $this->webhookHandler->handle('twilio', $eventType, $request->all());
        
        return response()->json(['success' => true]);
    }

    /**
     * Handle Vonage webhook
     */
    public function handleVonage(Request $request): JsonResponse
    {
        Log::info('Vonage webhook received', ['event' => $request->get('status')]);
        
        $this->webhookHandler->handle('vonage', $request->get('status') ?: 'unknown', $request->all());
        
        return response()->json(['success' => true]);
    }

    /**
     * Handle AWS SNS webhook
     */
    public function handleAwsSns(Request $request): JsonResponse
    {
        Log::info('AWS SNS webhook received', ['event' => $request->get('Type')]);
        
        // Handle SNS subscription confirmation
        if ($request->get('Type') === 'SubscriptionConfirmation') {
            $this->confirmSubscription($request->get('SubscribeURL'));
            return response()->json(['success' => true]);
        }
        
        $payload = json_decode($request->get('Message'), true) ?? [];
        $eventType = $request->get('EventType') ?? 'unknown';
        
        $this->webhookHandler->handle('aws_sns', $eventType, array_merge($request->all(), $payload));
        
        return response()->json(['success' => true]);
    }

    /**
     * Determine Twilio event type from request
     */
    protected function determineTwilioEventType(Request $request): string
    {
        if ($request->has('MessageStatus')) {
            return match ($request->get('MessageStatus')) {
                'delivered' => 'delivered',
                'failed' => 'failed',
                'sent' => 'sent',
                default => 'status',
            };
        }
        
        if ($request->has('MessageSid')) {
            return 'status';
        }
        
        if ($request->has('From')) {
            return 'inbound';
        }
        
        return 'unknown';
    }

    /**
     * Confirm SNS subscription
     */
    protected function confirmSubscription(string $subscribeUrl): void
    {
        try {
            \Http::get($subscribeUrl);
            Log::info('SNS subscription confirmed');
        } catch (\Exception $e) {
            Log::error('Failed to confirm SNS subscription', ['error' => $e->getMessage()]);
        }
    }
}
