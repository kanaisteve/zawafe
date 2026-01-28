<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ChatController extends Controller
{

    /**
     * Show chat app.
     */
    public function single()
    {
        return view('admin.apps.chat.single');
    }
}
