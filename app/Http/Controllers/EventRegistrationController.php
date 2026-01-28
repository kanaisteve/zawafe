<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use App\Services\UserService;
use App\Services\ImageService;
use App\Notifications\NewEventRegistration;
use App\Notifications\EventRegistration as EventRegistrationNotification;
use Illuminate\Support\Facades\Notification;
// use Illuminate\Support\Facades\Mail;
use App\Models\EventRegistration;
use App\Models\EventCategory;
use App\Models\Event;
use App\Models\User;
use App\Models\Role;
use Session;
use Auth;
use Mail;
use DB;

class EventRegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // Validation
        request()->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email'],
            'phone' => ['required', 'string', 'max:10'],
            'gender' => ['required'],
            'role' => ['required'],
            'address' => ['required', 'string'],
            'city' => ['required', 'string'],
            'country' => ['required', 'string'],
            'hear_about_us' => ['required', 'string'],
            'attend_field_trip' => ['required', 'string'],
        ]);

        $sys_admins = Role::where('slug', 'admin')->first()->users;
        $superAdmins = Role::where('slug', 'super-admin')->first()->users;

        // Merge and flatten collections
        $admins = $sys_admins->merge($superAdmins);

        // dd($admins);

        // $event = Event::where('id', $request->event_id)->first();
        $event = Event::findOrFail($request->event_id);

        $registration = EventRegistration::create([
            'event_id' => $request->event_id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'gender' => $request->gender,
            'role' => $request->role,
            'address' => $request->address,
            'city' => $request->city,
            // 'province' => $request->province,
            'country' => $request->country,
            'hear_about_us' => $request->hear_about_us,
            'protective_equipment' => $request->protective_equipment,
            'attend_field_trip' => $request->attend_field_trip,
        ]);

        // Determine notification type
        if ($request->role == 'organizer') {
            $type = 'organizer';
        } elseif ($request->role == 'sponsor') {
            $type = 'sponsor';
        } elseif ($request->role == 'partner') {
            $type = 'partner';
        } elseif ($request->role == 'speaker') {
            $type = 'speaker';
        } elseif ($request->role == 'exhibitor') {
            $type = 'exhibitor';
        } else {
            $type = 'participant';
        }

        Notification::send($admins, new NewEventRegistration($registration, $event, $type));

        // foreach (['sandra@luwsi.org', 'support@kanaitech.com'] as $recipient) {
        //     Mail::to($recipient)->send(new WeeklyReports($data));
        // }

        // Mail::to($request->user())->send(new EventRegistrationNotification($data));

        // send a notification to someone who is not stored as a "user" of your application
        Notification::route('mail', $request->email)
            ->notify(new EventRegistrationNotification($registration, $event, $type));

        // send a notification to someone who is stored as a "user" of your application
        // $user = User::where('email', $request->email)->first();
        // if ($user) {
        //     // Send notification to the specific user
        //     Notification::send($user, new NewEventRegistration($registration, $event, $type));
        // } else {
        //     // Handle case when user is not found
        //     return back()->with('error', 'User not found.');
        // }

        Session::flash('success', 'Event registration was successful. You will receive an email shortly.');
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
