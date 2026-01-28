<?php

namespace App\Http\Controllers\Admin;

use Intervention\Image\Laravel\Facades\Image;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\EventCategory;
use App\Models\Event;
use Session;
use Auth;
use DB;

class EventController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pending_events = Event::pending()->get();
        $approved_events = Event::approved()->get();

        return view('admin.events.index')
            ->with('events', Event::latest()->get())
            ->with('pending_events', $pending_events)
            ->with('approved_events', $approved_events)
            ->with('event_categories', EventCategory::all());
    }

    /**
     * Display a listing of the categories.
     */
    public function categories()
    {
        return view('admin.events.categories.index');
    }

    /**
     * Display category single.
     */
    public function category_single()
    {
        return view('admin.events.categories.show');
    }

    /**
     * Display event calendar.
     */
    public function calendar()
    {
        return view('admin.events.calendar');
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
        $request->validate([
            'title' => 'required|string',
            // 'event_type_id' => 'required',
            'event_category_id' => 'required',
            // 'organizer_id' => 'required',
            // 'location' => 'nullable|string',
            // 'map' => 'nullable|string',
            // 'image' => 'required|mimes:jpg,jpeg,png|max:2048', // Allow specific file types
            'image' => 'required|mimes:jpg,jpeg,png', // Allow specific file types
            // 'company_id' => 'required',
            // 'price' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
            'deadline' => 'required',
            // 'description' => 'required',
        ]);
        
        // Store the uploaded image
        // $file = $request->file('image');
        // $image = $request->file('image')->getClientOriginalName();
        // $imageName = pathinfo($image, PATHINFO_FILENAME) . '_' . date("his") . '.' . $file->getClientOriginalExtension();
        // $filename = Str::slug($request->name, '_') . '_' . date("his") . '.' . $file->getClientOriginalExtension();
        // $filePath = $file->store('assets', 'public');

        // $filePath = $file->storeAs('assets', $filename, 'public');
        // $imagePath = $file->storeAs('assets', $imageName, 'public');

        $image = $request->file('image');
        $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
        Image::read($image)->resize(825, 490)->save('uploads/events/' . $name_gen);
        $image_path = 'uploads/events/' . $name_gen;

        Event::create([
            // 'organizer_id' => $request->user_id,
            // 'event_type_id' => $request->event_type_id,
            'event_category_id' => $request->event_category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'theme' => $request->theme,
            'venue' => $request->venue,
            'description' => $request->description,
            'inquiries' => $request->inquiries,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'fieldtrip_start_date' => $request->fieldtrip_start_date,
            'fieldtrip_end_date' => $request->fieldtrip_end_date,
            'deadline' => $request->deadline,
            'price' => $request->price,
            'image' => $image_path,
            'status' => 'pending',
            'user_id' => Auth::id(), // Get the authenticated user's ID
            'organizer_id' => Auth::id(), // Get the authenticated user's ID
        ]);

        Session::flash('success', 'Event added successfully');
        return redirect()->route('admin.events.index');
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
        if ($request->file('image')) {

            $image_url = Event::findOrFail($id)->image;

            // Check if the old file path exists
            if (File::exists(public_path($image_url))) {
                File::delete(public_path($image_url));
            }

            $image = $request->file('image');
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            Image::read($image)->resize(825, 490)->save('uploads/events/' . $name_gen);
            $image_path = 'uploads/events/' . $name_gen;

            Event::findOrFail($id)->update([
                // 'organizer_id' => $request->user_id,
                // 'event_type_id' => $request->event_type_id,
                'event_category_id' => $request->event_category_id,
                'title' => $request->title,
                'slug' => Str::slug($request->title),
                'theme' => $request->theme,
                'venue' => $request->venue,
                'description' => $request->description,
                'inquiries' => $request->inquiries,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'fieldtrip_start_date' => $request->fieldtrip_start_date,
                'fieldtrip_end_date' => $request->fieldtrip_end_date,
                'deadline' => $request->deadline,
                'price' => $request->price,
                'image' => $image_path,
                'updated_by' => Auth::id(), // Get the authenticated user's ID
                // 'updated_at' => Carbon::now(),
            ]);

            Session::flash('success', 'Event updated with Image successfully');
            return redirect()->route('admin.events.index');
        } else {
            Event::findOrFail($id)->update([
                // 'organizer_id' => $request->user_id,
                // 'event_type_id' => $request->event_type_id,
                'event_category_id' => $request->event_category_id,
                'title' => $request->title,
                'slug' => Str::slug($request->title),
                'theme' => $request->theme,
                'venue' => $request->venue,
                'description' => $request->description,
                'inquiries' => $request->inquiries,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'fieldtrip_start_date' => $request->fieldtrip_start_date,
                'fieldtrip_end_date' => $request->fieldtrip_end_date,
                'deadline' => $request->deadline,
                'price' => $request->price,
                'image' => $image_path,
                'updated_by' => Auth::id(), // Get the authenticated user's ID
                // 'updated_at' => Carbon::now(),
            ]);

            Session::flash('success', 'Event updated without Image successfully');
            return redirect()->route('admin.events.index');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // dd($event);
        $event = Event::where('id', $id)->first();
        $image_path = $event->image;

        // Check if the old file path exists
        // if (File::exists(public_path($image_path))) {
        //     File::delete(public_path($image_path));
        // }

        // Check if the $image_path is a string and if the file exists before attempting to delete
        if (is_string($image_path) && file_exists(public_path($image_path))) {
            unlink(public_path($image_path));
        }

        $event->delete();

        Session::flash('info', 'Event permanently deleted.');
        return redirect()->back();
    }

    public function kill($id)
    {
        $event = Event::withTrashed()->where('id', $id)->first();
        // dd($event);
        $event->forceDelete();
        Session::flash('success', 'Event deleted permanently.');
        return redirect()->back();
    }

    public function trashed()
    {
        $events = Event::onlyTrashed()->get();

        return view('admin.events.trashed')
        ->with('pageTitle', 'Trashed Events')
        ->with('events', $events);
    }

    public function restore($id)
    {
        $event = Event::withTrashed()->where('id', $id)->first();
        $event->restore();
        Session::flash('info', 'Event restored successfully.');
        return redirect()->back();
        // return redirect()->route('events.index');
    }

    public function approve($id)
    {
        $event = Event::find($id);
        // $event->approve();
        $event->status = 'approved';
        $event->update();

        Session::flash('info', 'Event approved successfully.');
        return redirect()->back();
    }

    public function markAsPending($id)
    {
        $event = Event::find($id);
        $event->status = 'pending';
        $event->update();

        Session::flash('info', 'Event marked as pending.');
        return redirect()->back();
    }

    // import excel or csv file of events
    // public function import(Request $request)
    // {
    //     $request->validate([
    //         'file' => 'required|mimes:xlsx, csv, xls'
    //     ]);

    //     Excel::import(new EventsImport, $request->file);

    //     Session::flash('info', 'Events imported successfully.');
    //     return redirect()->route('admin.events.index');
    // }

    // export excel file of events
    // public function export()
    // {
    //     return Excel::download(new EventsExport, 'events.xlsx');
    // }

    // export csv file of events
    // public function exportCSV()
    // {
    //     return Excel::download(new EventsExport, 'events.csv');
    // }
}
