<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use App\Models\EventCategory;
use App\Models\Participant;
use App\Models\User;

class Event extends Model
{
    protected $guarded = [];

    // use SoftDeletes;

    /**
     * Scope to get only drafted events.
     */
    public function scopeDrafted($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Scope to get only pending events.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope to get only approved events.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    // an event belongs to an uploader (creator)
    public function uploader()
    {
        return $this->belongsTo(User::class);
        // return $this->belongsTo(User::class, 'user_id', 'id');
    }

    // an event belongs to an organizer
    public function organizer()
    {
        return $this->belongsTo(User::class);
        // return $this->belongsTo(User::class, 'organizer_id', 'id');
    }

    // an event belongs to an event category
    public function category()
    {
        // return $this->belongsTo(EventCategory::class);
        return $this->belongsTo(EventCategory::class, 'event_category_id', 'id');
    }

    // get related events
    public function relatedEvents()
    {
        return Event::where('event_category_id', $this->category_id)
                    ->where('id', '!=', $this->id) // Exclude the current event
                    ->latest()
                    ->limit(4) // Retrieve the latest 5 related events
                    ->get();
    }

    public function participants()
    {
        return $this->hasMany(Participant::class);
    }

    /**
     * bookmark email
     */
    public function bookmark()
    {
        return $this->update(['bookmarked' => true]);
    }

    /**
     * unbookmark email
     */
    public function unbookmark()
    {
        return $this->update(['bookmarked' => false]);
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
    
    public function getStartDateOnlyAttribute()
    {
        return Carbon::parse($this->start_date)->format('d');
    }
    
    public function getFieldTripDateOnlyAttribute()
    {
        return  Carbon::parse($this->fieldtrip_start_date)->format('d');
    }

    /**
     * Get the start date formatted to time
     *
     * @return string
     */
    public function getStartTimeAttribute()
    {
        return Carbon::parse($this->start_date)->format('H:i A');
    }

    /**
     * Get the start date formatted to timezone e.g. UTC, GMT, CAT, etc.
     *
     * @return string
     */
    public function getStartTimezoneAttribute()
    {
        return Carbon::parse($this->start_date)->format('T');
    }

    // format start date from 2024/12/4 to 4 December, 2024
    public function getFormattedStartDateAttribute()    
    {
        return Carbon::parse($this->start_date)->format('d M, Y');
    }

    // format start date from 2024/12/31 to Friday, 31 December, 2024
    public function getFullStartDateAttribute()
    {
        return Carbon::parse($this->start_date)->format('l, d F, Y');
        // return Carbon::parse($this->due_date)->format('D, d F, Y'); // returns to Fri, 31 December, 2024
    }

    /**
     * Get the due date formatted to time
     *
     * @return string
     */
    public function getDueTimeAttribute()
    {
        return Carbon::parse($this->end_date)->format('H:i A');
    }

    /**
     * Get the due date formatted to timezone e.g. UTC, GMT, CAT, etc.
     *
     * @return string
     */
    public function getDueTimezoneAttribute()
    {
        return Carbon::parse($this->start_date)->format('T');
    }

    // format start date from 2024/12/31 to 31 Dec
    public function getDueMonthAttribute()
    {
        return Carbon::parse($this->end_date)->format('d M');
    }

     // format start date from 2024/12/31 to 31 Dec, 2024
    public function getFormattedEndDateAttribute()
    {
        return Carbon::parse($this->end_date)->format('d F, Y');
    }

    // format start date from 2024/12/31 to Friday, 31 December, 2024
    public function getFullEndDateAttribute()
    {
        return Carbon::parse($this->end_date)->format('l, d F, Y');
        // return Carbon::parse($this->due_date)->format('D, d F, Y'); // returns to Fri, 31 December, 2024
    }
    
    public function getFieldTripStartDateFormattedAttribute()
    {
        return Carbon::parse($this->fieldtrip_start_date)->format('d F, Y');
    }
    
    public function getFieldTripEndDateFormattedAttribute()
    {
        return  Carbon::parse($this->fieldtrip_end_date)->format('d F, Y');
    }

    // format start date from 2024/12/31 to Friday, 31 December, 2024
    public function getFullFieldTripEndDateAttribute()
    {
        return Carbon::parse($this->fieldtrip_end_date)->format('l, d F, Y');
    }

    /**
     * Get the created_at date formatted to full-date with time
     *
     * @return string
     */
    public function getCreatedAtFullDateAttribute()
    {
        return $this->created_at->format('M d, Y, H:i');
    }
    
    public function getDeadlineFormattedAttribute() 
    {
        return Carbon::parse($this->deadline)->format('l, d F, Y');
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
        return $this->updated_at->format('d M, Y');
    }

    // $mail->created_at->diffForHumans(); // 1 Minute ago, 2 Week ago, etc
}
