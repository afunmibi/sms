<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SmsContact extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'phone_number',
        'name',
        'email',
        'tags',
        'is_active',
        'opt_out',
    ];

    protected $casts = [
        'tags' => 'array',
        'is_active' => 'boolean',
        'opt_out' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(SmsContactGroup::class, 'sms_contact_group_members', 'contact_id', 'contact_group_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeNotOptedOut($query)
    {
        return $query->where('opt_out', false);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeInGroup($query, $groupId)
    {
        return $query->whereHas('groups', function ($q) use ($groupId) {
            $q->where('sms_contact_groups.id', $groupId);
        });
    }

    public function getFormattedPhoneNumberAttribute(): string
    {
        return $this->phone_number;
    }
}
