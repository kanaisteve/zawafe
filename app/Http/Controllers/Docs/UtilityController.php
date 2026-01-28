<?php

namespace App\Http\Controllers\Docs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UtilityController extends Controller
{

    /**
     * Display docs for background utility.
     */
    public function background()
    {
        return view('docs.utilities.background');
    }

    /**
     * Display docs for borders utility.
     */
    public function borders()
    {
        return view('docs.utilities.borders');
    }

    /**
     * Display docs for colored links utility.
     */
    public function colored_links()
    {
        return view('docs.utilities.colored_links');
    }

    /**
     * Display docs for opacity utility.
     */
    public function opacity()
    {
        return view('docs.utilities.opacity');
    }

    /**
     * Display docs for ratio utility.
     */
    public function ratio()
    {
        return view('docs.utilities.ratio');
    }

    /**
     * Display docs for stacks utility.
     */
    public function stacks()
    {
        return view('docs.utilities.stacks');
    }

    /**
     * Display docs for text colors utility.
     */
    public function text_colors()
    {
        return view('docs.utilities.text_colors');
    }

    /**
     * Display docs for text utility.
     */
    public function text()
    {
        return view('docs.utilities.text');
    }

    /**
     * Display docs for text truncation utility.
     */
    public function text_truncation()
    {
        return view('docs.utilities.text_truncation');
    }

    /**
     * Display docs for vertical rule utility.
     */
    public function vertical_rule()
    {
        return view('docs.utilities.vertical_rule');
    }
}
