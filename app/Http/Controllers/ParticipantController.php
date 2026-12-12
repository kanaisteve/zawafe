<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Participant;
use App\Models\Event;
use App\Models\Feedback;
use Session;
use Auth;
use DB;

class ParticipantController extends Controller
{
    public function register(Request $request, $eventId)
    {
        $user = auth()->user();
        $event = Event::findOrFail($eventId);

        // Check if already registered
        if ($event->participants()->where('user_id', $user->id)->exists()) {
            return redirect()->back()->with('error', 'You are already registered for this event.');
        }

        // Register participant
        Participant::create([
            'user_id' => $user->id,
            'event_id' => $eventId,
            'paid' => false,
            'payment_status' => 'pending',
        ]);

        return redirect()->route('events.show', $eventId)->with('success', 'Registration successful.');
    }

    public function myRegistrations()
    {
        $registrations = auth()->user()->registrations()->with('event')->get();
        return view('participants.my_registrations', compact('registrations'));
    }

    public function provideFeedback(Request $request, $eventId)
    {
        $request->validate([
            'feedback' => 'required|string|max:1000',
        ]);

        Feedback::create([
            'user_id' => auth()->id(),
            'event_id' => $eventId,
            'feedback' => $request->feedback,
        ]);

        return back()->with('success', 'Feedback submitted successfully.');
    }
}
