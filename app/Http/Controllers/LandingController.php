<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingController extends Controller
{
    /**
     * show index landing page.
     */
    public function index()
    {
        return view('pages.landings.index');
    }

    /**
     * show education landing page.
     */
    public function education()
    {
        return view('pages.landings.education');
    }

    /**
     * show academy landing page.
     */
    public function academy()
    {
        return view('pages.landings.academy');
    }

    /**
     * show events landing page.
     */
    public function events()
    {
        return view('pages.landings.events');
    }

    /**
     * show lead event landing page.
     */
    public function lead_event()
    {
        return view('pages.landings.lead_event');
    }

    /**
     * show request access landing page.
     */
    public function request_access()
    {
        return view('pages.landings.request_access');
    }

    /**
     * show saas landing page.
     */
    public function saas()
    {
        return view('pages.landings.saas');
    }
}