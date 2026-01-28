<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use App\Models\Event;
use App\Models\User;
use Session;
use Auth;

class EventCategory extends Model
{

    // an event category belongs to an uploader (creator)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // an event category has many events.
    public function events()
    { // $event_category->events
        return $this->hasMany(Event::class);
    }

    // format start date from 2024/12/4 to 4 December, 2024
    public function getFormattedStartDateAttribute()
    {
        return Carbon::parse($this->start_date)->format('d M, Y');
    }

    // format start date from 2024/12/31 to 31 Dec, 2024
    public function getDueMonthAttribute()
    {
        return Carbon::parse($this->due_date)->format('d M');
    }

     // format start date from 2024/12/31 to 31 Dec, 2024
    public function getFormattedDueDateAttribute()
    {
        return Carbon::parse($this->due_date)->format('d M, Y');
    }

    // format start date from 2024/12/31 to 31 December, 2024
    public function getFullDueDateAttribute()
    {
        return Carbon::parse($this->due_date)->format('d F, Y');
    }
}
