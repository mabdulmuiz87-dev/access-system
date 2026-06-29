<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MemberController;
use App\Models\Activity;

/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/
Route::get('/', fn() => redirect('/login'));

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| AUTH PROTECTED ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | MEMBER DASHBOARD + DATA
    |--------------------------------------------------------------------------
    */
    Route::get('/member/dashboard', function () {

        $activities = Activity::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('member.dashboard', compact('activities'));

    })->name('member.dashboard');


    /*
    |--------------------------------------------------------------------------
    | MEMBER ACTIVITY STORE
    |--------------------------------------------------------------------------
    */
    Route::post('/member/activity', [MemberController::class, 'store']);


    /*
    |--------------------------------------------------------------------------
    | SUPERVISOR DASHBOARD (ALL DATA)
    |--------------------------------------------------------------------------
    */
    Route::middleware('can:is-supervisor')->group(function () {

        Route::get('/supervisor/dashboard', function () {

            $activities = Activity::with('user')
                ->latest()
                ->get();

            return view('supervisor.dashboard', compact('activities'));

        })->name('supervisor.dashboard');

    });

});