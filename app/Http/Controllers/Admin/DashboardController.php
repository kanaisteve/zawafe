<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Folder;
use App\Models\Document;
use App\Models\File;
use App\Models\EventRegistration;
use App\Models\EventCategory;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $pending_documents = Document::where('status', 'pending')
            ->where('uploaded_by', Auth::user()->id)
            ->get();

        $approved_documents = Document::where('status', 'approved')
            ->where('uploaded_by', Auth::user()->id)
            ->get();

        return view('dashboard.admin')
            ->with('pending_documents', $pending_documents)
            ->with('approved_documents', $approved_documents)
            ->with('folders', Folder::all())
            ->with('documents', Document::all())
            ->with('users', User::all())
            ->with('companies', Company::all())
            ->with('files', File::all())
            ->with('registrations', EventRegistration::latest()->get())
            ->with('total_events', Event::count())
            ->with('event_categories', EventCategory::all());
    }

    /**
     * Show the web analytics.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function analytics()
    {
        return view('admin.dashboard.analytics');
    }

    /**
     * Show notification history.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function notifications()
    {
        return view('admin.dashboard.notifications');
    }
}
