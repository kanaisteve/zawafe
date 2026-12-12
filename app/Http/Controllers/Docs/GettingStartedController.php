<?php

namespace App\Http\Controllers\Docs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GettingStartedController extends Controller
{
    /**
     * Display introduction to documentation.
     */
    public function index()
    {
        return view('docs.getting_started.index');
    }

    /**
     * Display environment setup.
     */
    public function env_setup()
    {
        return view('docs.getting_started.env_setup');
    }

    /**
     * Display working with gulp.
     */
    public function gulp()
    {
        return view('docs.getting_started.gulp');
    }

    /**
     * Display docs for compiled files.
     */
    public function compiled_files()
    {
        return view('docs.getting_started.compiled_files');
    }

    /**
     * Display docs for file structure.
     */
    public function file_structure()
    {
        return view('docs.getting_started.file_structure');
    }

    /**
     * Display docs for resources and assets.
     */
    public function resources()
    {
        return view('docs.getting_started.resources_assets');
    }

    /**
     * Display docs for changelog.
     */
    public function changelog()
    {
        return view('docs.getting_started.changelog');
    }
}
