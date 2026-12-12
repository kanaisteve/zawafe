<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccountSettingController extends Controller
{

    /**
     * Display edit profile edit page.
     */
    public function profile_edit()
    {
        return view('account_settings.profile_edit');
    }

    /**
     * Display edit profile privacy page.
     */
    public function profile_privacy()
    {
        return view('account_settings.profile_privacy');
    }

    /**
     * Display edit profile delete page.
     */
    public function profile_delete()
    {
        return view('account_settings.profile_delete');
    }

    /**
     * Display subscriptions page.
     */
    public function subscriptions()
    {
        return view('account_settings.subscriptions');
    }

    /**
     * Display billing info page.
     */
    public function billing_info()
    {
        return view('account_settings.billing_info');
    }

    /**
     * Display payment methods page.
     */
    public function payment_methods()
    {
        return view('account_settings.payment_methods');
    }

    /**
     * Display security settings page.
     */
    public function security()
    {
        return view('account_settings.security');
    }

    /**
     * Display social profile settings page.
     */
    public function social_profile()
    {
        return view('account_settings.social_profile');
    }

    /**
     * Display notifications settings page.
     */
    public function notifications()
    {
        return view('account_settings.notifications');
    }

    /**
     * Display linked accounts settings page.
     */
    public function linked_accounts()
    {
        return view('account_settings.linked_accounts');
    }
}
