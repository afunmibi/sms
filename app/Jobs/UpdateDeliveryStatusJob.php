<?php

namespace App\Jobs;

use App\Models\SmsMessage;
use App\Services\GatewayManager;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateDeliveryStatusJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected SmsMessage $smsMessage;

    /**
     * Create a new job instance.
     */
    public function __construct(SmsMessage $smsMessage)
    {
        $this->smsMessage = $smsMessage;
    }

    /**
     * Execute the job.
     */
    public function handle(GatewayManager $gatewayManager): void
    {
        if (empty($this->smsMessage->gateway_message_id)) {
            return;
        }

        try {
            $gateway = $gatewayManager->getGateway($this->smsMessage->gateway);
            $status = $gateway->getStatus($this->smsMessage->gateway_message_id);
            
            $newStatus = $this->mapGatewayStatus($status['status'] ?? '');
            
            $updateData = ['status' => $newStatus];
            
            if ($newStatus === 'delivered') {
                $updateData['delivered_at'] = now();
            } elseif ($newStatus === 'failed') {
                $updateData['failed_at'] = now();
                $updateData['error_message'] = $status['error_message'] ?? null;
            }
            
            $this->smsMessage->update($updateData);
            
        } catch (\Exception $e) {
            // Log error but don't retry indefinitely
            \Log::error('Failed to update SMS delivery status', [
                'message_id' => $this->smsMessage->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Map gateway-specific status to standard status
     */
    protected function mapGatewayStatus(string $gatewayStatus): string
    {
        $statusMap = [
            'delivered' => 'delivered',
            'sent' => 'sent',
            'queued' => 'queued',
            'failed' => 'failed',
            'undelivered' => 'failed',
            'rejected' => 'rejected',
        ];
        
        return $statusMap[strtolower($gatewayStatus)] ?? 'sent';
    }

    /**
     * Get the unique ID for this job
     */
    public function uniqueId(): string
    {
        return 'update_status_' . $this->smsMessage->id;
    }

    /**
     * Get the tags that should be assigned to the job.
     */
    public function tags(): array
    {
        return ['status_update', 'user_' . $this->smsMessage->user_id];
    }
}
