
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MasterPimpinanController;
use App\Http\Controllers\MeetingTypeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Guest Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegistrationForm'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.store');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Logout
    Route::post('/logout', [AuthController::class, 'destroy'])
        ->name('logout');

    /*
    |--------------------------------------------------------------------------
    | Superadmin
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:superadmin')->group(function () {
        Route::resource('users', UserController::class)
            ->except(['show']);
        Route::patch('/users/{user}/status', [UserController::class, 'toggleStatus'])
            ->name('users.toggle-status');
    });

    /*
    |--------------------------------------------------------------------------
    | Staff Pimpinan & Superadmin
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:staff_pimpinan|superadmin')->group(function () {

        // Agenda Masuk
        // Route::prefix('agenda-masuk')
        //     ->name('agenda-requests.')
        //     ->controller(AgendaRequestController::class)
        //     ->group(function () {

        //         Route::get('/', 'index')->name('index');
        //         Route::get('/{agendaRequest}', 'show')->name('show');

        //         // Hanya Staff Pimpinan yang dapat memverifikasi
        //         Route::middleware('role:staff_pimpinan')->group(function () {
        //             Route::post('/{agendaRequest}/teruskan', 'forward')
        //                 ->name('forward');

        //             Route::post('/{agendaRequest}/tolak', 'reject')
        //                 ->name('reject');
        //         });
        //     });

        // Master Pimpinan
        Route::resource('master-pimpinan', MasterPimpinanController::class)
        ->except(['show']);

        // Master Jenis Pertemuan
        Route::prefix('jenis-pertemuan')
            ->name('meeting-types.')
            ->controller(MeetingTypeController::class)
            ->group(function () {

                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{meetingType}/edit', 'edit')->name('edit');
                Route::put('/{meetingType}', 'update')->name('update');
                Route::patch('/{meetingType}/status', 'toggleStatus')
                    ->name('toggle-status');
            });
    });
});

/*
|--------------------------------------------------------------------------
| Root Route
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});
