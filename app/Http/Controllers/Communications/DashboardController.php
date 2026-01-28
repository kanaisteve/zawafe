<?php

namespace App\Http\Controllers\Communications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display cms overview.
     */
    public function overview()
    {
        return view('admin.posts.overview');
    }
}
