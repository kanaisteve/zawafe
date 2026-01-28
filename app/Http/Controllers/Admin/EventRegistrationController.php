<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use App\Services\ImageService;
use App\Models\EventRegistration;
use App\Models\EventCategory;
use App\Models\Event;
use Session;
use Auth;
use DB;

class EventRegistrationController extends Controller
{
    /**
     * The user service instance.
     *
     * @var \App\Services\UserService
     */
    protected $imageService;

    public function __construct(ImageService $imageService)
    {
        $this->imageService = $imageService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.registrations.index')
            ->with('registrations', EventRegistration::latest()->get())
            ->with('events', Event::latest()->get())
            ->with('event_categories', EventCategory::all());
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

        $registration = EventRegistration::create([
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
            'attend_field_trip' => $request->attend_field_trip,
        ]);

        Session::flash('success', 'Event registration was successful. An email will be sent shortly.');
        return redirect()->route('admin.users.index');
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
