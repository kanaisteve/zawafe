<?php

namespace App\Http\Controllers\Docs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SnippetController extends Controller
{
    /**
     * Display introduction to snippets.
     */
    public function index()
    {
        return view('docs.snippet.index');
    }

    /**
     * Display docs for accordions snippet.
     */
    public function accordions()
    {
        return view('docs.snippet.accordions');
    }

    /**
     * Display docs for card snippet.
     */
    public function card()
    {
        return view('docs.snippet.card');
    }

    /**
     * Display docs for chart snippet.
     */
    public function chart()
    {
        return view('docs.snippet.chart');
    }

    /**
     * Display docs for client snippet.
     */
    public function clients()
    {
        return view('docs.snippet.client');
    }

    /**
     * Display docs for cta snippet.
     */
    public function cta()
    {
        return view('docs.snippet.cta');
    }

    /**
     * Display docs for features snippet.
     */
    public function features()
    {
        return view('docs.snippet.features');
    }

    /**
     * Display docs for footer snippet.
     */
    public function footer()
    {
        return view('docs.snippet.footer');
    }

    /**
     * Display docs for header snippet.
     */
    public function header()
    {
        return view('docs.snippet.header');
    }

    /**
     * Display docs for hero snippet.
     */
    public function hero()
    {
        return view('docs.snippet.hero');
    }

    /**
     * Display docs for image snippet.
     */
    public function image()
    {
        return view('docs.snippet.image');
    }

    /**
     * Display docs for integration snippet.
     */
    public function integration()
    {
        return view('docs.snippet.integration');
    }

    /**
     * Display docs for pricing snippet.
     */
    public function pricing()
    {
        return view('docs.snippet.pricing');
    }

    /**
     * Display docs for reviews snippet.
     */
    public function reviews()
    {
        return view('docs.snippet.reviews');
    }

    /**
     * Display docs for slider snippet.
     */
    public function slider()
    {
        return view('docs.snippet.slider');
    }

    /**
     * Display docs for stats snippet.
     */
    public function stats()
    {
        return view('docs.snippet.stats');
    }

    /**
     * Display docs for tables snippet.
     */
    public function tables()
    {
        return view('docs.snippet.tables');
    }

    /**
     * Display docs for team snippet.
     */
    public function team()
    {
        return view('docs.snippet.team');
    }

    /**
     * Display docs for testimonials snippet.
     */
    public function testimonials()
    {
        return view('docs.snippet.testimonials');
    }

    /**
     * Display docs for user profile snippet.
     */
    public function user_profile()
    {
        return view('docs.snippet.user_profile');
    }
}
