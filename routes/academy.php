<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Instructor\DashboardController as InstructorDashboardController;
use App\Http\Controllers\Instructor\CourseController as InstructorCourseController;
use App\Http\Controllers\Instructor\ReviewController as InstructorReviewController;
use App\Http\Controllers\Instructor\EarningController as InstructorEarningController;
use App\Http\Controllers\Instructor\OrderController as InstructorOrderController;
use App\Http\Controllers\Instructor\StudentController as InstructorStudentController;
use App\Http\Controllers\Instructor\PayoutController as InstructorPayoutController;
use App\Http\Controllers\Instructor\QuizController as InstructorQuizController;

use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\PaymentController as StudentPaymentController;
use App\Http\Controllers\Student\InvoiceController as StudentInvoiceController;
use App\Http\Controllers\Student\QuizController as StudentQuizController;


// 1. Instructor Pages
Route::prefix('instructor')->name('instructor.')->group(function () {
    // Route::prefix('instructor')->middleware(['auth'])->name('instructor.')->group(function () {
    Route::controller(InstructorDashboardController::class)->group(function () {
        Route::get('/dashboard', 'index')->name('dashboard');
        Route::get('/profile', 'profile')->name('profile');
    });

    Route::controller(InstructorCourseController::class)->group(function () {
        Route::get('/courses', 'index')->name('courses.index');
        Route::get('/courses/create', 'create')->name('courses.create');
    });
    
    Route::controller(InstructorReviewController::class)->group(function () {
        Route::get('/reviews', 'index')->name('reviews.index');
    });
    
    Route::controller(InstructorEarningController::class)->group(function () {
        Route::get('/earnings', 'index')->name('earnings.index');
    });

    Route::controller(InstructorOrderController::class)->group(function () {
        Route::get('/orders', 'index')->name('orders.index');
    });
    
    Route::controller(InstructorStudentController::class)->group(function () {
        Route::get('/students', 'index')->name('students.index');
    });
    
    Route::controller(InstructorPayoutController::class)->group(function () {
        Route::get('/payouts', 'index')->name('payouts.index');
    });

    Route::controller(InstructorQuizController::class)->group(function () {
        Route::get('/quiz', 'index')->name('quiz.index');
        Route::get('/quiz/details', 'show')->name('quiz.show');
        Route::get('/quiz/result', 'result')->name('quiz.result');
    });
});

// 2. Student Pages
Route::prefix('student')->middleware(['auth'])->name('student.')->group(function () {
    
    Route::controller(StudentDashboardController::class)->group(function () {
        Route::get('/dashboard', 'index')->name('dashboard');
        Route::get('/welcome', 'welcome')->name('welcome');
        Route::get('/events/bookmarked', 'bookmarked_courses')->name('events.bookmarked');
    });

    Route::controller(StudentPaymentController::class)->group(function () {
        Route::get('/payments', 'payments')->name('payments');
    });
    
    Route::controller(StudentInvoiceController::class)->group(function () {
        Route::get('/invoices', 'index')->name('invoices');
        Route::get('/invoices/show', 'show')->name('invoices.show');
        Route::get('/invoices/pdf', 'pdf')->name('invoices.pdf');
    });

    Route::controller(StudentQuizController::class)->group(function () {
        Route::get('/quiz', 'index')->name('quiz.index');
        Route::get('/quiz/attempt', 'attempt')->name('quiz.attempt');
        Route::get('/quiz/start', 'start')->name('quiz.start');
        Route::get('/quiz/result', 'result')->name('quiz.result');
    });
});