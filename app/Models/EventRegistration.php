<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use App\Models\EventCategory;
use App\Models\Participant;
use App\Models\Event;
use App\Models\User;

class EventRegistration extends Model
{
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Mark the event as pending
     */
    public function markAsPending()
    {
        return $this->update(['status' => 'pending']);
    }

    /**
     * Mark the event as approved
     */
    public function markAsApproved()
    {
        return $this->update(['status' => 'approved']);
    }

    /**
     * Get the user's full name.
     *
     * @return string
     */
    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * Get the user's full name.
     *
     * @return string
     */
    public function getLocationAttribute()
    {
        return "{$this->city}, {$this->country}";
    }

    /**
     * Get the created_at date formatted to full-date
     *
     * @return string
     */
    public function getCreatedAtFullDateAttribute()
    {
        return $this->created_at->format('M d, Y, H:i');
    }

    /**
     * Get the created_at date formatted to date month year
     *
     * @return string
     */
    public function getCreatedAtFormattedAttribute()
    {
        return $this->created_at->format('d M, Y');
    }

    /**
     * Get the created_at date formatted to time
     *
     * @return string
     */
    public function getCreatedAtTimeAttribute()
    {
        return $this->created_at->format('H:i');
    }

    /**
     * Get the updated_at date formatted to date month year
     *
     * @return string
     */
    public function getUpdatedAtFormattedAttribute()
    {
        return $this->updated_at->format('d M Y');
    }

    // $mail->created_at->diffForHumans(); // 1 Minute ago, 2 Week ago, etc
}
