<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use App\Models\EventCategory;
use App\Models\Event;
use Session;
use Auth;
use DB;

class WebPageController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $categorySlugs = ['marathon', 'seminar', 'general'];
        /**
         * whereIn('slug', [...]) efficiently queries for all matching categories.
         * with('events') ensures that related events are loaded along with their categories.
         * pluck('events')->flatten() extracts all events from the retrieved categories and flattens them into a single collection.
         */
        
        $other_category = EventCategory::whereIn('slug', $categorySlugs)->with('events')->get(); // Get all events for the 'marathon', 'seminar', and 'general' categories
        $other_events = $other_category->pluck('events')->flatten(); // Flatten the collection to get all related events

        $workshop_events = EventCategory::where('slug', 'workshop')->first()?->events ?? collect([]); // first()?->events ensures that if no category is found, it doesn't throw an error. Instead, it assigns an empty collection using ?? collect([]).
        $forum_events = EventCategory::where('slug', 'forum')->first()?->events ?? collect([]);
        $webinar_events = EventCategory::where('slug', 'webinar')->first()?->events ?? collect([]);

        // $categoryIds = EventCategory::whereIn('slug', $categorySlugs)->pluck('id'); // Get category IDs for the given slugs
        // $other_events = Event::whereIn('category_id', $categoryIds)->get(); // Get events that belong to these categories

        $pending_events = Event::pending()->get();
        $approved_events = Event::approved()->get();
        $upcoming_events = Event::latest()->take(3)->get();

        // dd($workshop_events);

        return view('index')
            ->with('events', Event::latest()->get())
            ->with('pending_events', $pending_events)
            ->with('approved_events', $approved_events)
            ->with('upcoming_events', $upcoming_events)
            ->with('workshop_events', $workshop_events)
            ->with('webinar_events', $webinar_events)
            ->with('forum_events', $forum_events)
            ->with('other_events', $other_events)
            ->with('event_categories', EventCategory::all());
    }

    /**
     * Show about us page.
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * Show contact us page.
     */
    public function contact()
    {
        return view('pages.contact');
    }

    /**
     * Show course pricing page.
     */
    public function course_pricing()
    {
        return view('pages.pricing.course');
    }

    /**
     * Show event pricing page.
     */
    public function event_pricing()
    {
        return view('pages.pricing.event');
    }

    /**
     * Show compare course pricing plan page.
     */
    public function compare_course_plan()
    {
        return view('pages.pricing.compare_course_plan');
    }

    /**
     * Show compare event pricing plan page.
     */
    public function compare_event_plan()
    {
        return view('pages.pricing.compare_event_plan');
    }

    /**
     * Show all portfolios.
     */
    public function portfolio()
    {
        return view('pages.portfolio.index');
    }

    /**
     * Show portfolio single.
     */
    public function portfolio_single()
    {
        return view('pages.portfolio.single');
    }

    /**
     * Show all event filter list.
     */
    public function events()
    {
        return view('pages.event.filter_list')
            ->with('events', Event::latest()->get())
            ->with('event_categories', EventCategory::all());
    }

    /**
     * Show all event-single.
     */
    public function event_single(string $slug)
    {
        $event = Event::where('slug', $slug)->first();

        // Check if the event exists
        if (!$event) {
            abort(404, 'Event not found');
        }
        
        $related_events = $event->relatedEvents(); // Get related event
        

        // dd($event);

        return view('pages.event.single')
            ->with('event', $event)
            ->with('related_events', $related_events);
    }

    /**
     * Show event registration page.
     */
    public function event_registration(string $slug)
    {
        $event = Event::where('slug', $slug)->first();

        // Check if the event exists
        if (!$event) {
            abort(404, 'Event not found');
        }

        $related_events = $event->relatedEvents(); // Get related event

        // dd($event);

        return view('pages.event.registration')
            ->with('event', $event)
            ->with('related_events', $related_events);
    }

    /**
     * Show all event-resume.
     */
    public function event_resume()
    {
        return view('pages.event.resume');
    }

    /**
     * Show all event-category.
     */
    public function event_category()
    {
        return view('pages.event.category');
    }

    /**
     * Show all event-checkout.
     */
    public function event_checkout()
    {
        return view('pages.event.checkout');
    }

    /**
     * Show all event filter list.
     */
    public function event_filter_list()
    {
        return view('pages.event.filter_list');
    }

    /**
     * Show form to add new event.
     */
    public function event_add()
    {
        return view('pages.events.create');
    }

    /**
     * Show all course filter list.
     */
    public function courses()
    {
        return view('pages.course.filter_list');
    }

    /**
     * Show all course-single.
     */
    public function course_single()
    {
        return view('pages.course.single');
    }

    /**
     * Show all course-single-v2.
     */
    public function course_single_v2()
    {
        return view('pages.course.single_v2');
    }

    /**
     * Show all course-resume.
     */
    public function course_resume()
    {
        return view('pages.course.resume');
    }

    /**
     * Show all course-category.
     */
    public function course_category()
    {
        return view('pages.course.category');
    }

    /**
     * Show all course-checkout.
     */
    public function course_checkout()
    {
        return view('pages.course.checkout');
    }

    /**
     * Show all course filter list.
     */
    public function course_filter_list()
    {
        return view('pages.course.filter_list');
    }

    /**
     * Show form to add new course.
     */
    public function course_add()
    {
        return view('pages.course.create');
    }

    /**
     * Show course path.
     */
    public function course_path()
    {
        return view('pages.course.path.listing');
    }

    /**
     * Show course path single.
     */
    public function course_path_single()
    {
        return view('pages.course.path.single');
    }

    /**
     * Show blog posts.
     */
    public function blog()
    {
        return view('pages.blog.listing');
    }

    /**
     * Show blog posts with sidebar.
     */
    public function blog_sidebar()
    {
        return view('pages.blog.sidebar');
    }

    /**
     * Show blog single.
     */
    public function article()
    {
        return view('pages.blog.article');
    }

    /**
     * Show blog category.
     */
    public function blog_category()
    {
        return view('pages.blog.category');
    }

    /**
     * Show latest jobs.
     */
    public function jobs()
    {
        return view('pages.jobs.landing');
    }

    /**
     * Show job listing.
     */
    public function job_listing()
    {
        return view('pages.jobs.listing');
    }

    /**
     * Show job grid.
     */
    public function job_grid()
    {
        return view('pages.jobs.grid');
    }

    /**
     * Show job grid.
     */
    public function job_single()
    {
        return view('pages.jobs.single');
    }

    /**
     * Show companies.
     */
    public function companies()
    {
        return view('pages.companies.single');
    }

    /**
     * Show company listing.
     */
    public function company_listing()
    {
        return view('pages.companies.listing');
    }

    /**
     * Show company details.
     */
    public function company_single()
    {
        return view('pages.companies.single');
    }

    /**
     * Show form to create a new company in the system.
     */
    public function company_create()
    {
        return view('pages.companies.create');
    }

    /**
     * Show company about.
     */
    public function company_about()
    {
        return view('pages.companies.about');
    }

    /**
     * Show company reveiws.
     */
    public function company_reviews()
    {
        return view('pages.companies.reviews');
    }

    /**
     * Show company jobs.
     */
    public function company_jobs()
    {
        return view('pages.companies.jobs');
    }

    /**
     * Show form to post company job.
     */
    public function company_post_job()
    {
        return view('pages.companies.post_job');
    }

    /**
     * Show company benefits.
     */
    public function company_benefits()
    {
        return view('pages.companies.benefits');
    }

    /**
     * Show company photos.
     */
    public function company_photos()
    {
        return view('pages.companies.photos');
    }

    /**
     * Show form to upload resume.
     */
    public function upload_resume()
    {
        return view('pages.companies.upload_resume');
    }

    /**
     * Show career overview.
     */
    public function career_overview()
    {
        return view('pages.career.overview');
    }

    /**
     * Show career listing.
     */
    public function career_listing()
    {
        return view('pages.career.listing');
    }

    /**
     * Show career single.
     */
    public function career_single()
    {
        return view('pages.career.single');
    }

    /**
     * Show coming soon.
     */
    public function coming_soon()
    {
        return view('pages.specialty.coming_soon');
    }

    /**
     * Show error 404.
     */
    public function error_404()
    {
        return view('pages.specialty.error_404');
    }

    /**
     * Show maintenance mode.
     */
    public function maintenance_mode()
    {
        return view('pages.specialty.maintenance_mode');
    }

    /**
     * Show terms and conditions.
     */
    public function terms_conditions()
    {
        return view('pages.specialty.terms');
    }

    /**
     * Show help center.
     */
    public function help_center()
    {
        return view('pages.help_center.landing');
    }

    /**
     * Show help center faq.
     */
    public function help_center_faq()
    {
        return view('pages.help_center.faq');
    }

    /**
     * Show help center guide.
     */
    public function help_center_guide()
    {
        return view('pages.help_center.guide');
    }

    /**
     * Show help center guide-single.
     */
    public function help_center_guide_single()
    {
        return view('pages.help_center.guide_single');
    }

    /**
     * Show help center support.
     */
    public function help_center_support()
    {
        return view('pages.help_center.support');
    }
}
