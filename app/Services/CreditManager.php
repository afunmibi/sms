<?php

namespace App\Services;

use App\Events\CreditLow;
use App\Models\SmsCredit;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CreditManager
{
    protected float $lowBalanceThreshold;

    public function __construct()
    {
        $this->lowBalanceThreshold = config('sms.low_balance_threshold', 10);
    }

    /**
     * Deduct credits from user balance
     */
    public function deductCredits(User $user, float $amount, ?int $messageId = null): bool
    {
        return DB::transaction(function () use ($user, $amount, $messageId) {
            if (!$user->hasSufficientCredits($amount)) {
                return false;
            }

            $user->decrement('sms_credits', $amount);
            
            $this->recordTransaction($user, 'usage', -$amount, $messageId);
            
            $this->checkLowBalance($user);
            
            return true;
        });
    }

    /**
     * Add credits to user balance
     */
    public function addCredits(User $user, float $amount, string $type = 'bonus', ?string $description = null): SmsCredit
    {
        return DB::transaction(function () use ($user, $amount, $type, $description) {
            $user->increment('sms_credits', $amount);
            
            return $this->recordTransaction($user, $type, $amount, null, $description);
        });
    }

    /**
     * Refund credits to user balance
     */
    public function refundCredits(User $user, float $amount, ?int $messageId = null): SmsCredit
    {
        return $this->addCredits($user, $amount, 'refund', "Refund for message #{$messageId}");
    }

    /**
     * Record credit transaction
     */
    protected function recordTransaction(
        User $user,
        string $type,
        float $amount,
        ?int $messageId = null,
        ?string $description = null
    ): SmsCredit {
        return SmsCredit::create([
            'user_id' => $user->id,
            'credits' => $user->fresh()->sms_credits,
            'type' => $type,
            'amount' => $amount,
            'balance_after' => $user->fresh()->sms_credits,
            'description' => $description ?? ucfirst($type) . ' transaction',
        ]);
    }

    /**
     * Check if user has low balance and send notification
     */
    protected function checkLowBalance(User $user): void
    {
        if ($user->sms_credits <= $this->lowBalanceThreshold) {
            event(new CreditLow($user));
        }
    }

    /**
     * Get credit balance for user
     */
    public function getBalance(User $user): float
    {
        return $user->sms_credits;
    }

    /**
     * Get credit history for user
     */
    public function getHistory(User $user, int $limit = 50)
    {
        return SmsCredit::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Calculate cost for message
     */
    public function calculateMessageCost(int $segments): float
    {
        return $segments * config('sms.cost_per_segment', 0.01);
    }

    /**
     * Check if user can afford message
     */
    public function canAfford(User $user, int $segments): bool
    {
        $cost = $this->calculateMessageCost($segments);
        return $user->hasSufficientCredits($cost);
    }
}
