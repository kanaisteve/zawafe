<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('participant.events.index');
    }

    /**
     * Show all event-category.
     */
    public function category()
    {
        return view('participant.events.category');
    }

    /**
     * Show all event-checkout.
     */
    public function checkout()
    {
        return view('participant.events.checkout');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('participant.events.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        return view('participant.events.single');
    }

    /**
     * Show all event-single-v2.
     */
    public function single()
    {
        return view('participant.events.single_v2');
    }

    /**
     * Show all event-resume.
     */
    public function resume()
    {
        return view('participant.events.resume');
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
