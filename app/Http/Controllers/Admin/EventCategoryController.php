<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventCategory;
use Illuminate\Support\Str;
use Session;
use Auth;

class EventCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.events.categories.index')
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
        $request->validate([
            'name' => 'required',
        ]);

        $event_category = new EventCategory;
        $event_category->name = $request->name;
        $event_category->slug = Str::slug($request->name);
        $event_category->save();

        Session::flash('success', 'Event Category created successfully');
        return redirect()->route('admin.event_categories.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $slug)
    {
        $event_category = EventCategory::where('slug', $slug)->first();
        // $event_category = EventCategory::findOrFail($id);

        return view('admin.events.categories.show')
            ->with('event_category', $event_category);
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
    public function update(Request $request, string $slug)
    {
        $event_category = EventCategory::where('slug', $slug)->first();

        $event_category->name = $request->name;
        $event_category->slug = str_slug($request->name);
        $event_category->update();

        Session::flash('success', 'Event Category updated');
        return redirect()->route('admin.event_categories.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $slug)
    {
        $event_category = EventCategory::where('slug', $slug)->first();

        // delete events associted with the event_category when the event_category is deleted
        if ($event_category->events->count() > 0) {
            foreach ($event_category->events as $event) {
                $event->forceDelete();
            }
        }

        // delete type
        $event_category->delete();

        Session::flash('info', 'Event Category deleted.');
        return redirect()->route('admin.event_categories.index');
    }
}
