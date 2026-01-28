<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SiteSettingController extends Controller
{
    /**
     * Display general settings.
     */
    public function general()
    {
        return view('admin.site_settings.general');
    }

    /**
     * Display google settings.
     */
    public function google()
    {
        return view('admin.site_settings.general');
    }

    /**
     * Display social settings.
     */
    public function social()
    {
        return view('admin.site_settings.social');
    }

    /**
     * Display social login settings.
     */
    public function social_login()
    {
        return view('admin.site_settings.social_login');
    }

    /**
     * Display payment settings.
     */
    public function payment()
    {
        return view('admin.site_settings.payment');
    }

    /**
     * Display smtp settings.
     */
    public function smtp()
    {
        return view('admin.site_settings.smtp');
    }
}
