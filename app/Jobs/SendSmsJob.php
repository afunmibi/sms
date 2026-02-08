<?php

namespace App\Jobs;

use App\Models\SmsMessage;
use App\Services\SmsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendSmsJob implements ShouldQueue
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
    public function handle(SmsService $smsService): void
    {
        // Skip if message was already processed
        if (in_array($this->smsMessage->status, ['sent', 'delivered', 'failed'])) {
            return;
        }

        $this->smsMessage->update(['status' => 'queued']);
        
        $smsService->processSms($this->smsMessage);
    }

    /**
     * Get the unique ID for this job
     */
    public function uniqueId(): string
    {
        return 'sms_' . $this->smsMessage->id;
    }

    /**
     * Get the tags that should be assigned to the job.
     */
    public function tags(): array
    {
        return ['sms', 'send', 'user_' . $this->smsMessage->user_id];
    }
}
