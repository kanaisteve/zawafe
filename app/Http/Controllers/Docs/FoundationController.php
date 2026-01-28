<?php

namespace App\Http\Controllers\Docs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FoundationController extends Controller
{

    /**
     * Display docs for typography.
     */
    public function typography()
    {
        return view('docs.foundation.typography');
    }

    /**
     * Display docs for color codes.
     */
    public function colors()
    {
        return view('docs.foundation.colors');
    }

    /**
     * Display docs for shadows.
     */
    public function shadows()
    {
        return view('docs.foundation.shadows');
    }
}
