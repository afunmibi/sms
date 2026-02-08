<?php

namespace App\Jobs;

use App\Models\SmsContact;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;

class ImportContactsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected User $user;
    protected string $filePath;
    protected int $groupId;
    protected int $userId;

    /**
     * Create a new job instance.
     */
    public function __construct(User $user, string $filePath, int $groupId = 0)
    {
        $this->user = $user;
        $this->filePath = $filePath;
        $this->groupId = $groupId;
        $this->userId = $user->id;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $csv = Reader::createFromPath(storage_path('app/private/' . $this->filePath), 'r');
            $csv->setHeaderOffset(0);
            
            $headers = $csv->getHeader();
            $phoneColumn = $this->findPhoneColumn($headers);
            $nameColumn = $this->findNameColumn($headers);
            $emailColumn = $this->findEmailColumn($headers);
            
            $records = $csv->getRecords();
            $imported = 0;
            $duplicates = 0;
            
            DB::transaction(function () use ($records, $phoneColumn, $nameColumn, $emailColumn, &$imported, &$duplicates) {
                foreach ($records as $record) {
                    $phoneNumber = $this->cleanPhoneNumber($record[$phoneColumn] ?? '');
                    
                    if (empty($phoneNumber)) {
                        continue;
                    }

                    // Check for duplicate
                    $exists = SmsContact::where('user_id', $this->userId)
                        ->where('phone_number', $phoneNumber)
                        ->exists();

                    if ($exists) {
                        $duplicates++;
                        continue;
                    }

                    $contact = SmsContact::create([
                        'user_id' => $this->userId,
                        'phone_number' => $phoneNumber,
                        'name' => $record[$nameColumn] ?? null,
                        'email' => $record[$emailColumn] ?? null,
                        'is_active' => true,
                        'opt_out' => false,
                    ]);

                    // Add to group if specified
                    if ($this->groupId > 0) {
                        $contact->groups()->attach($this->groupId);
                    }

                    $imported++;
                }
            });

            // Clean up uploaded file
            \Storage::delete($this->filePath);
            
            // Log import results (could notify user)
            \Log::info('Contact import completed', [
                'user_id' => $this->userId,
                'imported' => $imported,
                'duplicates' => $duplicates,
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Contact import failed', [
                'user_id' => $this->userId,
                'error' => $e->getMessage(),
            ]);
            
            throw $e;
        }
    }

    /**
     * Find phone number column in CSV headers
     */
    protected function findPhoneColumn(array $headers): string
    {
        $phonePatterns = ['phone', 'phone_number', 'mobile', 'cell', 'tel', 'telephone', 'number'];
        
        foreach ($headers as $header) {
            foreach ($phonePatterns as $pattern) {
                if (stripos($header, $pattern) !== false) {
                    return $header;
                }
            }
        }
        
        return $headers[0]; // Return first column if no match
    }

    /**
     * Find name column in CSV headers
     */
    protected function findNameColumn(array $headers): ?string
    {
        $namePatterns = ['name', 'contact_name', 'full_name', 'first_name'];
        
        foreach ($headers as $header) {
            foreach ($namePatterns as $pattern) {
                if (stripos($header, $pattern) !== false) {
                    return $header;
                }
            }
        }
        
        return null;
    }

    /**
     * Find email column in CSV headers
     */
    protected function findEmailColumn(array $headers): ?string
    {
        foreach ($headers as $header) {
            if (stripos($header, 'email') !== false) {
                return $header;
            }
        }
        
        return null;
    }

    /**
     * Clean and format phone number
     */
    protected function cleanPhoneNumber(string $phone): string
    {
        // Remove all non-numeric characters
        $cleaned = preg_replace('/[^0-9]/', '', $phone);
        
        // Add country code if needed
        if (strlen($cleaned) === 10) {
            $cleaned = '1' . $cleaned; // Assuming US country code
        }
        
        return $cleaned;
    }

    /**
     * Get the unique ID for this job
     */
    public function uniqueId(): string
    {
        return 'import_contacts_' . $this->userId . '_' . time();
    }

    /**
     * Get the tags that should be assigned to the job.
     */
    public function tags(): array
    {
        return ['import', 'contacts', 'user_' . $this->userId];
    }
}
