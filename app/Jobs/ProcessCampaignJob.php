<?php

namespace App\Jobs;

use App\Models\SmsCampaign;
use App\Models\SmsContact;
use App\Services\SmsService;
use App\Services\TemplateParser;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class ProcessCampaignJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected SmsCampaign $campaign;
    protected int $batchSize;
    protected int $currentOffset;

    /**
     * Create a new job instance.
     */
    public function __construct(SmsCampaign $campaign, int $batchSize = 100, int $currentOffset = 0)
    {
        $this->campaign = $campaign;
        $this->batchSize = $batchSize;
        $this->currentOffset = $currentOffset;
    }

    /**
     * Execute the job.
     */
    public function handle(SmsService $smsService, TemplateParser $templateParser): void
    {
        $this->campaign->update(['status' => 'processing']);

        $contacts = $this->getContacts();
        
        if ($contacts->isEmpty()) {
            $this->campaign->update(['status' => 'completed']);
            return;
        }

        DB::transaction(function () use ($contacts, $smsService, $templateParser) {
            foreach ($contacts as $contact) {
                try {
                    $message = $this->campaign->message;
                    
                    // Replace variables if template exists
                    if ($this->campaign->template) {
                        $message = $templateParser->parse($this->campaign->message, [
                            'name' => $contact->name,
                            'phone' => $contact->phone_number,
                        ]);
                    }

                    $smsService->sendSingleSms(
                        $this->campaign->user,
                        $contact->phone_number,
                        $message,
                        null,
                        ['campaign_id' => $this->campaign->id]
                    );

                    $this->campaign->increment('sent_count');
                } catch (\Exception $e) {
                    $this->campaign->increment('failed_count');
                }
            }
        });

        // Check if there are more contacts to process
        $remainingContacts = $this->getRemainingContactsCount();
        
        if ($remainingContacts > 0) {
            // Dispatch next batch
            ProcessCampaignJob::dispatch(
                $this->campaign,
                $this->batchSize,
                $this->currentOffset + $this->batchSize
            )->delay(now()->seconds(5));
        } else {
            $this->campaign->update(['status' => 'completed']);
        }
    }

    /**
     * Get contacts for current batch
     */
    protected function getContacts()
    {
        return SmsContact::where('user_id', $this->campaign->user_id)
            ->notOptedOut()
            ->active()
            ->whereHas('groups', function ($query) {
                $query->whereIn('sms_contact_groups.id', $this->campaign->contactGroups()->pluck('id'));
            })
            ->skip($this->currentOffset)
            ->take($this->batchSize)
            ->get();
    }

    /**
     * Get remaining contacts count
     */
    protected function getRemainingContactsCount(): int
    {
        return SmsContact::where('user_id', $this->campaign->user_id)
            ->notOptedOut()
            ->active()
            ->whereHas('groups', function ($query) {
                $query->whereIn('sms_contact_groups.id', $this->campaign->contactGroups()->pluck('id'));
            })
            ->count() - ($this->currentOffset + $this->batchSize);
    }

    /**
     * Get the unique ID for this job
     */
    public function uniqueId(): string
    {
        return 'campaign_' . $this->campaign->id . '_' . $this->currentOffset;
    }

    /**
     * Get the tags that should be assigned to the job.
     */
    public function tags(): array
    {
        return ['campaign', 'campaign_' . $this->campaign->id];
    }
}
