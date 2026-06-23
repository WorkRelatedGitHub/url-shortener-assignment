<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ShortUrlController;
use App\Http\Controllers\SuperAdminController;
use Illuminate\Support\Facades\Route;


Route::middleware('auth')->get('/s/{code}', [ShortUrlController::class, 'resolve'])->name('short-url.resolve');


Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');     // Done       
    Route::post('/login', [AuthController::class, 'login']);     // Done 

    Route::get('/invitations/{token}', [InvitationController::class, 'show'])->name('invitation.show');
    Route::post('/invitations/{token}', [InvitationController::class, 'accept'])->name('invitation.accept');
});


Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');   //Done


    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


    Route::get('/urls/create', [ShortUrlController::class, 'create'])->name('urls.create');
    Route::post('/urls', [ShortUrlController::class, 'store'])->name('urls.store');

// super admin  Done
    Route::middleware('role:superadmin')->prefix('superadmin')->name('superadmin.')->group(function () {
        Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/short-urls', [SuperAdminController::class, 'shortUrls'])->name('short-urls');
        Route::get('/companies/create', [SuperAdminController::class, 'createCompanyForm'])->name('companies.create');
        Route::post('/companies', [SuperAdminController::class, 'createCompany'])->name('companies.store');
        Route::get('/companies/{company}/invite', [SuperAdminController::class, 'showInviteForm'])->name('invite.form');
        Route::post('/companies/{company}/invite', [SuperAdminController::class, 'sendInvitation'])->name('invite.send');
    });

//  admin  Done
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/invite', [AdminController::class, 'showInviteForm'])->name('invite.form');
        Route::post('/invite', [AdminController::class, 'sendInvitation'])->name('invite.send');
        Route::get('/invitations', [AdminController::class, 'invitations'])->name('invitations');
    });


    Route::middleware('role:member,sales,manager')->prefix('member')->name('member.')->group(function () {
        Route::get('/dashboard', [MemberController::class, 'dashboard'])->name('dashboard');
    });
});

// Root redirect
Route::get('/', fn() => redirect()->route('login'));
