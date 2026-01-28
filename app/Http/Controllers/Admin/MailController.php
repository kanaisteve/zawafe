<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MailController extends Controller
{

    /**
     * Show mail inbox.
     */
    public function inbox()
    {
        return view('admin.apps.mail.inbox');
    }

    /**
     * Show mail inbox details.
     */
    public function inbox_details()
    {
        return view('admin.apps.mail.show');
    }

    /**
     * Show mail drafts.
     */
    public function drafts()
    {
        return view('admin.apps.mail.drafts');
    }
}
