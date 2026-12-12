<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\WebPageController;
use App\Http\Controllers\AccountSettingController;

use App\Http\Controllers\EventController;
use App\Http\Controllers\EventRegistrationController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;

use App\Http\Controllers\Admin\PartnerController as AdminPartnerController;
use App\Http\Controllers\Admin\DocumentController as AdminDocumentController;

use App\Http\Controllers\Admin\EventCategoryController as AdminEventCategoryController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\EventRegistrationController as AdminEventRegistrationController;

use App\Http\Controllers\Communications\DashboardController as CommunicationsDashboardController;
use App\Http\Controllers\MEOfficer\DashboardController as MEOfficerDashboardController;
use App\Http\Controllers\EventPlanner\DashboardController as EventPlannerDashboardController;
use App\Http\Controllers\Attendee\DashboardController as AttendeeDashboardController;

use App\Http\Controllers\Participant\DashboardController as ParticipantDashboardController;
use App\Http\Controllers\Participant\PaymentController as ParticipantPaymentController;
use App\Http\Controllers\Participant\InvoiceController as ParticipantInvoiceController;

use App\Http\Controllers\Admin\LayoutController as AdminLayoutController;

use App\Http\Controllers\Admin\ChatController as AdminChatController;
use App\Http\Controllers\Admin\TaskController as AdminTaskController;
use App\Http\Controllers\Admin\MailController as AdminMailController;

use App\Http\Controllers\Admin\ComponentController as AdminComponentController;
use App\Http\Controllers\Admin\SiteSettingController as AdminSiteSettingController;

// Route::get('/', function () {
//     return view('index');
// })->name('index');

Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 1. Landing Pages
Route::controller(LandingController::class)->group(function () {
    Route::get('/index', 'index')->name('landing.welcome');
    Route::get('/landing-education', 'education')->name('landing.education');
    Route::get('/landing-academy', 'academy')->name('landing.academy');
    Route::get('/landing-events', 'events')->name('landing.events');
    Route::get('/landing/lead-event', 'lead_event')->name('landing.lead.event');
    Route::get('/landing/request-access', 'request_access')->name('landing.request.access');
    Route::get('/landing-saas', 'saas')->name('landing.saas');
});

// 2. Guest Web Pages
Route::controller(WebPageController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');

    Route::get('/course/pricing', 'course_pricing')->name('course.pricing');
    Route::get('/event/pricing', 'event_pricing')->name('event.pricing');
    Route::get('/pricing/compare/course-plan', 'compare_course_plan')->name('compare.course.plan');
    Route::get('/pricing/compare/event-plan', 'compare_event_plan')->name('compare.event.plan');

    Route::get('/portfolio', 'portfolio')->name('portfolio');
    Route::get('/portfolio-single', 'portfolio_single')->name('portfolio.single');

    Route::get('/events', 'events')->name('events');
    Route::get('/event/{slug}', 'event_single')->name('event.single');
    Route::get('/event-registration/{slug}', 'event_registration')->name('event.registration');
    Route::get('/pages/event-checkout', 'event_checkout')->name('event.checkout');
    Route::get('/pages/event-filter-list', 'event_filter_list')->name('event.filter.list');
    Route::get('/pages/add-event', 'event_add')->name('event.add');

    Route::get('/courses', 'courses')->name('courses');
    Route::get('/course-single', 'course_single')->name('course.single');
    Route::get('/course-single-v2', 'course_single_v2')->name('course.single.v2');
    Route::get('/course-resume', 'course_resume')->name('course.resume');
    Route::get('/course-category', 'course_category')->name('course.category');
    Route::get('/course-checkout', 'course_checkout')->name('course.checkout');
    Route::get('/course-filter-list', 'course_filter_list')->name('course.filter.list');
    Route::get('/instructor/add-course', 'course_add')->name('course.add');

    Route::get('/course-path', 'course_path')->name('course.path');
    Route::get('/course-path-single', 'course_path_single')->name('course.path.single');

    Route::get('/blog', 'blog')->name('blog.listing');
    Route::get('/blog-sidebar', 'blog_sidebar')->name('blog');
    Route::get('/blog-single', 'article')->name('blog.single');
    Route::get('/blog-category', 'blog_category')->name('blog.category');

    Route::get('/career-overview', 'career_overview')->name('career.overview');
    Route::get('/career-listing', 'career_listing')->name('career.listing');
    Route::get('/career-single', 'career_single')->name('career.single');
    
    Route::get('/jobs', 'jobs')->name('jobs.home');
    Route::get('/job-listing', 'job_listing')->name('job.listing');
    Route::get('/job-grid', 'job_grid')->name('job.grid');
    Route::get('/job-single', 'job_single')->name('job.single');

    Route::get('/companies', 'companies')->name('landing.company');
    Route::get('/company-listing', 'company_listing')->name('company.listing');
    Route::get('/company-single', 'company_single')->name('company.single');
    Route::get('/create-company', 'company_create')->name('company.create');
    Route::get('/company-about', 'company_about')->name('company.about');
    Route::get('/company-reviews', 'company_reviews')->name('company.reviews');
    Route::get('/company-jobs', 'company_jobs')->name('company.jobs');
    Route::get('/company-post-job', 'company_post_job')->name('company.post.job');
    Route::get('/company-benefits', 'company_benefits')->name('company.benefits');
    Route::get('/company-photos', 'company_photos')->name('company.photos');
    Route::get('/company/upload-resume', 'upload_resume')->name('upload.resume');
    
    Route::get('/coming-soon', 'coming_soon')->name('coming.soon');
    Route::get('/error-404', 'error_404')->name('error.404');
    Route::get('/maintenance-mode', 'maintenance_mode')->name('maintenance.mode');
    Route::get('/terms-and-conditions', 'terms_conditions')->name('terms.and.conditions');
    
    Route::get('/help-center', 'help_center')->name('help.center');
    Route::get('/help-center/faq', 'help_center_faq')->name('help.center.faq');
    Route::get('/help-center/guide', 'help_center_guide')->name('help.center.guide');
    Route::get('/help-center/guide-single', 'help_center_guide_single')->name('help.center.guide.single');
    Route::get('/help-center/support', 'help_center_support')->name('help.center.support');
});

Route::resource('event_registrations', EventRegistrationController::class);

// 3. Account Setting Pages
Route::controller(AccountSettingController::class)->group(function () {
    Route::get('/profile/edit', 'profile_edit')->name('profile.edit');
    Route::get('/profile/privacy', 'profile_privacy')->name('profile.privacy');
    Route::get('/profile/delete', 'profile_delete')->name('profile.delete');

    Route::get('/subscriptions', 'subscriptions')->name('subscriptions');
    Route::get('/settings/payment-methods', 'payment_methods')->name('payment.methods');
    Route::get('/settings/billing-info', 'billing_info')->name('billing.info');

    Route::get('/settings/social-profiles', 'social_profile')->name('social.profile');
    Route::get('/settings/security', 'security')->name('security.setttings');
    Route::get('/settings/notifications', 'notifications')->name('notifications.setttings');
    Route::get('/settings/linked-accounts', 'linked_accounts')->name('linked.accounts.setttings');
});

// 4. Home Pages
Route::controller(HomeController::class)->group(function () {
    Route::get('/home', 'index')->name('home');
});

// 5. Participant Pages
Route::prefix('participant')->middleware(['auth'])->name('participant.')->group(function () {
    Route::controller(ParticipantDashboardController::class)->group(function () {
        Route::get('/dashboard', 'index')->name('dashboard');
        Route::get('/welcome', 'welcome')->name('welcome');
    });
    
    Route::controller(EventController::class)->group(function () {
        Route::get('/event-show', 'show')->name('events.show');
        Route::get('/event-single', 'single')->name('events.single');
        Route::get('/event-resume', 'resume')->name('events.resume');
        Route::get('/event-category', 'category')->name('events.category');
        Route::get('/event-checkout', 'event_checkout')->name('events.checkout');
        Route::get('/event-filter-list', 'event_filter_list')->name('events.filter.list');
        Route::get('/add-event', 'event_add')->name('events.add');
    });
    Route::resource('events', EventController::class);
});

// 6. Attendee Pages
Route::prefix('attendee')->middleware(['auth'])->name('attendee.')->group(function () {
    Route::controller(AttendeeDashboardController::class)->group(function () {
        Route::get('/dashboard', 'index')->name('dashboard');
    });
});

// 7. Event Planner Pages
Route::prefix('event-planner')->middleware(['auth'])->name('event.planner.')->group(function () {
    Route::controller(EventPlannerDashboardController::class)->group(function () {
        Route::get('/event-planner/dashboard', 'index')->name('dashboard');
    });
});

// 8. Communications Officer Pages
Route::prefix('communications')->middleware(['auth'])->name('communications.')->group(function () {
    Route::controller(CommunicationsDashboardController::class)->group(function () {
        Route::get('/dashboard', 'overview')->name('dashboard');
    });
});

// 9. M&E Officer Pages
Route::prefix('monitoring-evaluation-officer')->middleware(['auth'])->name('meo.')->group(function () {
    Route::controller(MEOfficerDashboardController::class)->group(function () {
        Route::get('/dashboard', 'index')->name('dashboard');
    });
});

// 10. Admin Dashboard
Route::prefix('admin')->middleware(['auth'])->name('admin.')->group(function () {
    Route::controller(AdminDashboardController::class)->group(function () {
        Route::get('/dashboard', 'index')->name('dashboard');
        Route::get('/analytics', 'analytics')->name('analytics');
        Route::get('/notification-history', 'notifications')->name('notification.history');
    });

    Route::controller(AdminUserController::class)->group(function () {
        Route::get('/users/partners', 'partners')->name('users.partners');
        Route::get('/users/organizers', 'organizers')->name('users.organizers');
        Route::get('/users/speakers', 'speakers')->name('users.speakers');
        Route::get('/users/participants', 'participants')->name('users.participants');
    });    
    Route::resource('users', AdminUserController::class);

    Route::resource('partners', AdminPartnerController::class);
    
    Route::resource('event_categories', AdminEventCategoryController::class);
    Route::controller(AdminEventController::class)->group(function () {
        Route::get('/events/approve/{id}', 'approve')->name('event.approve');
        Route::get('/events/pending/{id}', 'markAsPending')->name('event.pending');
        Route::get('/events/trashed', 'trashed')->name('events.trashed');
        Route::post('/trash/event/{id}', 'trash')->name('event.trash');
        Route::get('/events/kill/{id}', 'kill')->name('event.kill');
        Route::get('/events/restore/{id}', 'restore')->name('event.restore');
        Route::get('/events/category', 'categories')->name('events.category');
        Route::get('/events/category-single', 'category_single')->name('events.category.single');
        Route::get('/events/calendar', 'calendar')->name('events.calendar');
    });
    Route::resource('events', AdminEventController::class);

    Route::resource('registrations', AdminEventRegistrationController::class);
    
    Route::controller(AdminCourseController::class)->group(function () {
        Route::get('/courses', 'index')->name('courses.index');
        Route::get('/courses/category', 'categories')->name('courses.category');
        Route::get('/courses/category-single', 'category_single')->name('courses.category.single');
    });

    Route::controller(AdminDocumentController::class)->group(function () {
        Route::post('/documents/import', 'import')->name('documents.import');
        Route::get('/documents/export', 'export')->name('documents.export');
        Route::get('/documents/grid', 'grid')->name('documents.grid');
        Route::post('/trash/document/{id}', 'trash')->name('documents.trash');
        Route::get('/documents/trashed', 'trashed')->name('documents.trashed');
        Route::get('/restore/document/{id}', 'restore')->name('restore.document');
        Route::get('/download/documents/{id}', 'download')->name('download.document');
    });
    Route::resource('documents', AdminDocumentController::class);
    
    Route::controller(AdminPostController::class)->group(function () {
        Route::get('/cms/overview', 'overview')->name('cms.overview');
        Route::get('/cms/posts', 'index')->name('cms.posts.index');
        Route::get('/cms/posts/create', 'create')->name('cms.posts.create');
        Route::get('/cms/posts/category', 'category')->name('cms.posts.category');
    });

    Route::controller(AdminProjectController::class)->group(function () {
        Route::get('/projects', 'index')->name('projects.index');
        Route::get('/projects-grid', 'grid')->name('projects.grid');
        Route::get('/projects/create', 'create')->name('projects.create');
        Route::get('/project/overview', 'overview')->name('projects.overview');
        Route::get('/project/tasks', 'tasks')->name('projects.tasks.index');
        Route::get('/project/tasks-kanban', 'tasks_kanban')->name('tasks.kanban');
        Route::get('/project/budget', 'budget')->name('projects.budget');
        Route::get('/project/team', 'team')->name('projects.team');
        Route::get('/project/files', 'files')->name('projects.files');
        Route::get('/project/summary', 'summary')->name('projects.summary');
    });

    Route::controller(AdminProductController::class)->group(function () {
        Route::get('/ecommerce/products', 'index')->name('ecommerce.products.index');
        Route::get('/ecommerce/products/grid', 'grid')->name('ecommerce.products.grid');
        Route::get('/ecommerce/products/grid-with-sidebar', 'grid_sidebar')->name('ecommerce.products.grid.sidebar');
        Route::get('/ecommerce/products/single', 'show')->name('ecommerce.products.single');
        Route::get('/ecommerce/products/single-v2', 'show_v2')->name('ecommerce.products.single.v2');
        Route::get('/ecommerce/products/create', 'create')->name('ecommerce.products.create');
        Route::get('/ecommerce/shopping-cart', 'cart')->name('ecommerce.cart');
        Route::get('/ecommerce/checkout', 'checkout')->name('ecommerce.checkout');
    });

    Route::controller(AdminOrderController::class)->group(function () {
        Route::get('/ecommerce/orders', 'index')->name('ecommerce.orders.index');
        Route::get('/ecommerce/orders/show', 'show')->name('ecommerce.orders.show');
        Route::get('/ecommerce/orders/history', 'history')->name('ecommerce.orders.history');
        Route::get('/ecommerce/orders/summary', 'summary')->name('ecommerce.orders.summary');
    });
    
    Route::controller(AdminCustomerController::class)->group(function () {
        Route::get('/ecommerce/customers', 'index')->name('ecommerce.customers.index');
        Route::get('/ecommerce/customers/create', 'create')->name('ecommerce.customers.create');
        Route::get('/ecommerce/customers/show', 'show')->name('ecommerce.customers.show');
    });

    Route::controller(AdminLayoutController::class)->group(function () {
        Route::get('/layouts/vertical', 'vertical')->name('layouts.vertical');
        Route::get('/layouts/horizontal', 'horizontal')->name('layouts.horizontal');
        Route::get('/layouts/compact', 'compact')->name('layouts.compact');
    });
    
    Route::controller(AdminComponentController::class)->group(function () {
        Route::get('/components/basic-tables', 'basic_tables')->name('components.tables.basic');
        Route::get('/components/datatables', 'datatables')->name('components.tables.datatables');
    });
    
    Route::controller(AdminChatController::class)->group(function () {
        Route::get('/chat-app', 'single')->name('chat.app');
    });

    Route::controller(AdminMailController::class)->group(function () {
        Route::get('/mails', 'inbox')->name('mail.inbox');
        Route::get('/inbox/show', 'inbox_details')->name('mail.details');
        Route::get('/mails/drafts', 'drafts')->name('mail.drafts');
    });

    Route::controller(AdminSiteSettingController::class)->group(function () {
        Route::get('/settings/general', 'general')->name('settings.general');
        Route::get('/settings/google', 'google')->name('settings.google');
        Route::get('/settings/social', 'social')->name('settings.social');
        Route::get('/settings/social-login', 'social_login')->name('settings.social.login');
        Route::get('/settings/payment', 'payment')->name('settings.payment');
        Route::get('/settings/smtp', 'smtp')->name('settings.smtp');
    });

});

require __DIR__.'/auth.php';
require __DIR__.'/docs.php';
require __DIR__.'/academy.php';
