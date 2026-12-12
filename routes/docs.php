<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Docs\GettingStartedController as GettingStartedDocsController;
use App\Http\Controllers\Docs\FoundationController as FoundationDocsController;
use App\Http\Controllers\Docs\SnippetController as SnippetDocsController;
use App\Http\Controllers\Docs\ComponentController as ComponentDocsController;
use App\Http\Controllers\Docs\FormController as FormDocsController;
use App\Http\Controllers\Docs\UtilityController as UtilityDocsController;
use App\Http\Controllers\DocumentationController;

Route::controller(GettingStartedDocsController::class)->group(function () {
    Route::get('/docs', 'index')->name('docs.index');
    Route::get('/docs/environment-setup', 'env_setup')->name('docs.env.setup');
    Route::get('/docs/working-with-gulp', 'gulp')->name('docs.gulp');
    Route::get('/docs/compiled-files', 'compiled_files')->name('docs.compiled.files');
    Route::get('/docs/file-structure', 'file_structure')->name('docs.file.structure');
    Route::get('/docs/resources-and-assets', 'resources')->name('docs.resources');
    Route::get('/docs/changelog', 'changelog')->name('docs.changelog');
});

Route::controller(FoundationDocsController::class)->group(function () {
    Route::get('/docs/typography', 'typography')->name('docs.typography');
    Route::get('/docs/colors', 'colors')->name('docs.colors');
    Route::get('/docs/shadows', 'shadows')->name('docs.shadows');
});

Route::controller(SnippetDocsController::class)->group(function () {
    Route::get('/docs/bootstrap-5-snippets', 'index')->name('docs.snippet.index');
    Route::get('/docs/accordions-snippet', 'accordions')->name('docs.snippet.accordions');
    Route::get('/docs/card-snippet', 'card')->name('docs.snippet.card');
    Route::get('/docs/chart-snippet', 'chart')->name('docs.snippet.chart');
    Route::get('/docs/client-snippet', 'clients')->name('docs.snippet.clients');
    Route::get('/docs/cta-snippet', 'cta')->name('docs.snippet.cta');
    Route::get('/docs/features-snippet', 'features')->name('docs.snippet.features');
    Route::get('/docs/footer-snippet', 'footer')->name('docs.snippet.footer');
    Route::get('/docs/header-snippet', 'header')->name('docs.snippet.header');
    Route::get('/docs/hero-snippet', 'hero')->name('docs.snippet.hero');
    Route::get('/docs/image-snippet', 'image')->name('docs.snippet.image');
    Route::get('/docs/integration-snippet', 'integration')->name('docs.snippet.integration');
    Route::get('/docs/pricing-snippet', 'pricing')->name('docs.snippet.pricing');
    Route::get('/docs/reviews-snippet', 'reviews')->name('docs.snippet.reviews');
    Route::get('/docs/slider-snippet', 'slider')->name('docs.snippet.slider');
    Route::get('/docs/stats-snippet', 'stats')->name('docs.snippet.stats');
    Route::get('/docs/tables-snippet', 'tables')->name('docs.snippet.tables');
    Route::get('/docs/team-snippet', 'team')->name('docs.snippet.team');
    Route::get('/docs/testimonials-snippet', 'testimonials')->name('docs.snippet.testimonials');
    Route::get('/docs/user-profile-snippet', 'user_profile')->name('docs.snippet.user.profile');
});

Route::controller(ComponentDocsController::class)->group(function () {
    Route::get('/docs/components/accordions', 'accordions')->name('docs.components.accordions');
    Route::get('/docs/components/alerts', 'alerts')->name('docs.components.alerts');
    Route::get('/docs/components/avatar', 'avatar')->name('docs.components.avatar');
    Route::get('/docs/components/badge', 'badge')->name('docs.components.badge');
    Route::get('/docs/components/breadcrumb', 'breadcrumb')->name('docs.components.breadcrumb');
    Route::get('/docs/components/buttons', 'buttons')->name('docs.components.buttons');
    Route::get('/docs/components/button-group', 'button_group')->name('docs.components.button_group');
    Route::get('/docs/components/card', 'card')->name('docs.components.card');
    Route::get('/docs/components/carousel', 'carousel')->name('docs.components.carousel');
    Route::get('/docs/components/close-button', 'close_button')->name('docs.components.close_button');
    Route::get('/docs/components/collapse', 'collapse')->name('docs.components.collapse');
    Route::get('/docs/components/dropdowns', 'dropdowns')->name('docs.components.dropdowns');
    Route::get('/docs/components/images', 'images')->name('docs.components.images');
    Route::get('/docs/components/list-group', 'list_group')->name('docs.components.list_group');
    Route::get('/docs/components/modal', 'modal')->name('docs.components.modal');
    Route::get('/docs/components/navs-and-tabs', 'navs_tabs')->name('docs.components.navs_tabs');
    Route::get('/docs/components/navbar', 'navbar')->name('docs.components.navbar');
    Route::get('/docs/components/offcanvas', 'offcanvas')->name('docs.components.offcanvas');
    Route::get('/docs/components/pagination', 'pagination')->name('docs.components.pagination');
    Route::get('/docs/components/placeholders', 'placeholders')->name('docs.components.placeholders');
    Route::get('/docs/components/popovers', 'popovers')->name('docs.components.popovers');
    Route::get('/docs/components/progress', 'progress')->name('docs.components.progress');
    Route::get('/docs/components/scrollspy', 'scrollspy')->name('docs.components.scrollspy');
    Route::get('/docs/components/spinners', 'spinners')->name('docs.components.spinners');
    Route::get('/docs/components/tables', 'tables')->name('docs.components.tables');
    Route::get('/docs/components/toasts', 'toasts')->name('docs.components.toasts');
    Route::get('/docs/components/tooltips', 'tooltips')->name('docs.components.tooltips');
});

Route::controller(FormDocsController::class)->group(function () {
    Route::get('/docs/forms/basic-forms', 'basic_forms')->name('docs.forms.basic');
    Route::get('/docs/forms/advanced-forms', 'advanced_forms')->name('docs.forms.advanced');
    Route::get('/docs/forms/dropzone', 'dropzone')->name('docs.forms.dropzone');
    Route::get('/docs/forms/datepicker', 'datepicker')->name('docs.forms.datepicker');
    Route::get('/docs/forms/input-group', 'input_group')->name('docs.forms.input.group');
    Route::get('/docs/forms/input-mask', 'input_mask')->name('docs.forms.input.mask');
    Route::get('/docs/forms/quill-editor', 'quill_editor')->name('docs.forms.quill.editor');
    Route::get('/docs/forms/tagify', 'tagify')->name('docs.forms.tagify');
});

Route::controller(UtilityDocsController::class)->group(function () {
    Route::get('/docs/utilities/background', 'background')->name('docs.utilities.background');
    Route::get('/docs/utilities/borders', 'borders')->name('docs.utilities.borders');
    Route::get('/docs/utilities/colored-links', 'colored_links')->name('docs.utilities.colored.links');
    Route::get('/docs/utilities/opacity', 'opacity')->name('docs.utilities.opacity');
    Route::get('/docs/utilities/ratio', 'ratio')->name('docs.utilities.ratio');
    Route::get('/docs/utilities/stacks', 'stacks')->name('docs.utilities.stacks');
    Route::get('/docs/utilities/text-colors', 'text_colors')->name('docs.utilities.colors');
    Route::get('/docs/utilities/text', 'text')->name('docs.utilities.text');
    Route::get('/docs/utilities/text-truncation', 'text_truncation')->name('docs.utilities.text.truncation');
    Route::get('/docs/utilities/vertical-rull', 'vertical_rule')->name('docs.utilities.vertical.rule');
});