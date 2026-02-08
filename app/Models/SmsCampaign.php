<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SmsCampaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'template_id',
        'message',
        'scheduled_at',
        'status',
        'total_recipients',
        'sent_count',
        'delivered_count',
        'failed_count',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'status' => 'string',
        'total_recipients' => 'integer',
        'sent_count' => 'integer',
        'delivered_count' => 'integer',
        'failed_count' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(SmsTemplate::class, 'template_id');
    }

    public function contactGroups(): BelongsToMany
    {
        return $this->belongsToMany(SmsContactGroup::class, 'sms_campaign_contact_groups')
            ->withTimestamps();
    }

    public function messages(): HasMany
    {
        return $this->hasMany(SmsMessage::class, 'campaign_id');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }

    public function scopeProcessing($query)
    {
        return $query->where('status', 'processing');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function getDeliveryRateAttribute(): float
    {
        if ($this->sent_count === 0) {
            return 0;
        }
        
        return ($this->delivered_count / $this->sent_count) * 100;
    }

    public function getProgressAttribute(): float
    {
        if ($this->total_recipients === 0) {
            return 0;
        }
        
        return ($this->sent_count / $this->total_recipients) * 100;
    }
}
