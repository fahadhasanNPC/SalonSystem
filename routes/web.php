<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\ProfileController as CustomerProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\ApplicantController as OwnerApplicantController;
use App\Http\Controllers\Owner\EmployeeController as OwnerEmployeeController;
use App\Http\Controllers\Owner\JobController as OwnerJobController;
use App\Http\Controllers\Owner\PayrollController as OwnerPayrollController;
use App\Http\Controllers\Owner\SalonController as OwnerSalonController;
use App\Http\Controllers\Owner\ServiceController as OwnerServiceController;
use App\Http\Controllers\Owner\TimeSlotController as OwnerTimeSlotController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SalonController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/salons', [SalonController::class, 'index'])->name('salons.index');
Route::get('/salons/{salon}', [SalonController::class, 'show'])->name('salons.show');
Route::get('/careers', [CareerController::class, 'index'])->name('careers.index');
Route::get('/careers/{job}', [CareerController::class, 'show'])->name('careers.show');
Route::post('/careers/{job}/apply', [CareerController::class, 'apply'])->middleware('throttle:6,1')->name('careers.apply');

/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Any logged-in user (customer or owner)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'read'])->name('notifications.read');

    Route::get('/appointments/{appointment}', [AppointmentController::class, 'show'])->name('appointments.show');
    Route::post('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::post('/appointments/{appointment}/messages', [MessageController::class, 'store'])->name('messages.store');
});

/*
|--------------------------------------------------------------------------
| Customers
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', EnsureRole::class . ':customer'])->group(function () {
    Route::get('/customer/dashboard', [CustomerDashboardController::class, 'index'])->name('customer.dashboard');
    Route::get('/customer/profile', [CustomerProfileController::class, 'edit'])->name('customer.profile');
    Route::put('/customer/profile', [CustomerProfileController::class, 'update'])->name('customer.profile.update');

    Route::get('/salons/{salon}/book', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/salons/{salon}/book', [BookingController::class, 'store'])->name('booking.store');
    Route::post('/appointments/{appointment}/book-again', [BookingController::class, 'again'])->name('booking.again');

    Route::get('/appointments/{appointment}/payment', [PaymentController::class, 'show'])->name('payment.show');
    Route::post('/appointments/{appointment}/payment', [PaymentController::class, 'process'])->name('payment.process');

    Route::post('/salons/{salon}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
});

/*
|--------------------------------------------------------------------------
| Salon owners
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', EnsureRole::class . ':salon_owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {
        Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');

        Route::get('/salon', [OwnerSalonController::class, 'edit'])->name('profile');
        Route::put('/salon', [OwnerSalonController::class, 'update'])->name('profile.update');
        Route::delete('/salon/images/{image}', [OwnerSalonController::class, 'destroyImage'])->name('images.destroy');

        Route::get('/services', [OwnerServiceController::class, 'index'])->name('services.index');
        Route::post('/services', [OwnerServiceController::class, 'store'])->name('services.store');
        Route::put('/services/{service}', [OwnerServiceController::class, 'update'])->name('services.update');
        Route::delete('/services/{service}', [OwnerServiceController::class, 'destroy'])->name('services.destroy');

        Route::get('/team', [OwnerEmployeeController::class, 'index'])->name('employees.index');
        Route::post('/team', [OwnerEmployeeController::class, 'store'])->name('employees.store');
        Route::delete('/team/{employee}', [OwnerEmployeeController::class, 'destroy'])->name('employees.destroy');

        Route::get('/availability', [OwnerTimeSlotController::class, 'index'])->name('timeslots.index');
        Route::post('/availability', [OwnerTimeSlotController::class, 'store'])->name('timeslots.store');
        Route::delete('/availability/{timeSlot}', [OwnerTimeSlotController::class, 'destroy'])->name('timeslots.destroy');

        Route::get('/careers', [OwnerJobController::class, 'index'])->name('jobs.index');
        Route::get('/careers/new', [OwnerJobController::class, 'create'])->name('jobs.create');
        Route::post('/careers', [OwnerJobController::class, 'store'])->name('jobs.store');
        Route::get('/careers/{job}/edit', [OwnerJobController::class, 'edit'])->name('jobs.edit');
        Route::put('/careers/{job}', [OwnerJobController::class, 'update'])->name('jobs.update');
        Route::post('/careers/{job}/toggle', [OwnerJobController::class, 'toggle'])->name('jobs.toggle');
        Route::delete('/careers/{job}', [OwnerJobController::class, 'destroy'])->name('jobs.destroy');
        Route::get('/careers/{job}/applicants', [OwnerApplicantController::class, 'index'])->name('jobs.applicants');
        Route::put('/applicants/{application}', [OwnerApplicantController::class, 'update'])->name('applicants.update');
        Route::post('/applicants/{application}/hire', [OwnerApplicantController::class, 'hire'])->name('applicants.hire');
        Route::get('/applicants/{application}/cv', [OwnerApplicantController::class, 'cv'])->name('applicants.cv');

        Route::get('/payroll', [OwnerPayrollController::class, 'index'])->name('payroll.index');
        Route::post('/payroll/generate', [OwnerPayrollController::class, 'generate'])->name('payroll.generate');
        Route::post('/payroll/pay-all', [OwnerPayrollController::class, 'payAll'])->name('payroll.pay-all');
        Route::put('/payroll/{payment}', [OwnerPayrollController::class, 'update'])->name('payroll.update');
        Route::post('/payroll/{payment}/pay', [OwnerPayrollController::class, 'pay'])->name('payroll.pay');
        Route::delete('/payroll/{payment}', [OwnerPayrollController::class, 'destroy'])->name('payroll.destroy');
        Route::put('/payroll/employees/{employee}', [OwnerPayrollController::class, 'salary'])->name('payroll.salary');

        Route::post('/appointments/{appointment}/confirm', [AppointmentController::class, 'confirm'])->name('appointments.confirm');
        Route::post('/appointments/{appointment}/complete', [AppointmentController::class, 'complete'])->name('appointments.complete');
    });
