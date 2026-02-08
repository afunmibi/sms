<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'sms_credits',
        'api_key',
        'api_key_secret',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
        'api_key_secret',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
            'sms_credits' => 'decimal:2',
        ];
    }

    /**
     * SMS Relationships
     */
    public function smsMessages(): HasMany
    {
        return $this->hasMany(SmsMessage::class);
    }

    public function smsTemplates(): HasMany
    {
        return $this->hasMany(SmsTemplate::class);
    }

    public function smsContacts(): HasMany
    {
        return $this->hasMany(SmsContact::class);
    }

    public function smsContactGroups(): HasMany
    {
        return $this->hasMany(SmsContactGroup::class);
    }

    public function smsCampaigns(): HasMany
    {
        return $this->hasMany(SmsCampaign::class);
    }

    public function smsCredits(): HasMany
    {
        return $this->hasMany(SmsCredit::class);
    }

    /**
     * Check if user has sufficient credits
     */
    public function hasSufficientCredits(int $requiredCredits): bool
    {
        return $this->sms_credits >= $requiredCredits;
    }

    /**
     * Deduct credits from user balance
     */
    public function deductCredits(int $amount): bool
    {
        if (!$this->hasSufficientCredits($amount)) {
            return false;
        }

        $this->decrement('sms_credits', $amount);
        return true;
    }

    /**
     * Add credits to user balance
     */
    public function addCredits(int $amount): void
    {
        $this->increment('sms_credits', $amount);
    }

    /**
     * Generate API key for user
     */
    public function generateApiKey(): string
    {
        $this->api_key = 'sms_' . md5($this->id . time() . random_bytes(16));
        $this->api_key_secret = hash('sha256', random_bytes(32));
        $this->save();
        
        return $this->api_key;
    }

    /**
     * Check if API key matches
     */
    public function validateApiKey(string $key): bool
    {
        return $this->api_key === $key;
    }
}
