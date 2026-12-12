<?php

namespace App\Http\Controllers\Docs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FormController extends Controller
{

    /**
     * Display docs for basic forms.
     */
    public function basic_forms()
    {
        return view('docs.forms.basic_forms');
    }

    /**
     * Display docs for advanced forms.
     */
    public function advanced_forms()
    {
        return view('docs.forms.advanced_forms');
    }

    /**
     * Display docs for dropzone.
     */
    public function dropzone()
    {
        return view('docs.forms.dropzone');
    }

    /**
     * Display docs for datepicker.
     */
    public function datepicker()
    {
        return view('docs.forms.flatpickr');
    }

    /**
     * Display docs for input group.
     */
    public function input_group()
    {
        return view('docs.forms.input_group');
    }

    /**
     * Display docs for input-mask.
     */
    public function input_mask()
    {
        return view('docs.forms.input_mask');
    }

    /**
     * Display docs for quill_editor.
     */
    public function quill_editor()
    {
        return view('docs.forms.quill_editor');
    }

    /**
     * Display docs for tagify.
     */
    public function tagify()
    {
        return view('docs.forms.tagify');
    }
}
