
<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AgendaRequestController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MasterPimpinanController;
use App\Http\Controllers\MeetingTypeController;
use App\Http\Controllers\UserController;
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
        Route::get('/riwayat-agenda', [AgendaController::class, 'history'])
            ->name('agendas.history');
        Route::get('/riwayat-agenda/cetak', [AgendaController::class, 'printHistory'])
            ->name('agendas.history.print');
    });

    /*
    |--------------------------------------------------------------------------
    | Staff Pimpinan & Superadmin
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:staff_pimpinan|superadmin')->group(function () {

        Route::get('/agenda-masuk', [AgendaRequestController::class, 'index'])->name('agenda-requests.inbox');
        Route::get('/agenda-masuk/{agendaRequest}', [AgendaRequestController::class, 'show'])->name('agenda-requests.inbox.show');
        Route::post('/agenda-masuk/{agendaRequest}/teruskan', [AgendaRequestController::class, 'forward'])->name('agenda-requests.forward');
        Route::post('/agenda-masuk/{agendaRequest}/tolak', [AgendaRequestController::class, 'rejectStaff'])->name('agenda-requests.reject-staff');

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

    Route::middleware('role:pemohon')->group(function () {
        Route::resource('agenda-requests', AgendaRequestController::class);
    });

    Route::middleware('role:pimpinan')->group(function () {
        Route::get('/persetujuan-agenda', [AgendaRequestController::class, 'index'])->name('agenda-requests.approvals');
        Route::get('/persetujuan-agenda/{agendaRequest}', [AgendaRequestController::class, 'show'])->name('agenda-requests.approvals.show');
        Route::post('/persetujuan-agenda/{agendaRequest}/setujui', [AgendaRequestController::class, 'approve'])->name('agenda-requests.approve');
        Route::post('/persetujuan-agenda/{agendaRequest}/tolak', [AgendaRequestController::class, 'rejectLeader'])->name('agenda-requests.reject-leader');
    });

    Route::middleware('role:staff_pimpinan|pimpinan|superadmin')->group(function () {
        Route::get('/agendas', [AgendaController::class, 'index'])->name('agendas.index');
        Route::get('/agendas/{agenda}', [AgendaController::class, 'show'])->name('agendas.show');
        Route::put('/agendas/{agenda}', [AgendaController::class, 'update'])->name('agendas.update')->middleware('role:staff_pimpinan|superadmin');
        Route::patch('/agendas/{agenda}/status', [AgendaController::class, 'status'])->name('agendas.status')->middleware('role:staff_pimpinan|superadmin');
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
