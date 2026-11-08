
<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AgendaRequestController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MasterPimpinanController;
use App\Http\Controllers\MeetingTypeController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Display Routes
|--------------------------------------------------------------------------
*/

Route::get('/display/jadwal-pimpinan', [AgendaController::class, 'display'])
    ->name('display.agendas');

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
        ->name('dashboard')
        ->middleware('permission:dashboard.view');

    // Logout
    Route::post('/logout', [AuthController::class, 'destroy'])
        ->name('logout');

    /*
    |--------------------------------------------------------------------------
    | Superadmin
    |--------------------------------------------------------------------------
    */

    Route::middleware('permission:users.manage')->group(function () {
        Route::resource('users', UserController::class)
            ->except(['show']);
        Route::patch('/users/{user}/status', [UserController::class, 'toggleStatus'])
            ->name('users.toggle-status');
    });

    Route::get('/riwayat-agenda', [AgendaController::class, 'history'])
        ->name('agendas.history')
        ->middleware('permission:agendas.history.view');

    Route::get('/riwayat-agenda/cetak', [AgendaController::class, 'printHistory'])
        ->name('agendas.history.print')
        ->middleware('permission:agendas.history.print');

    /*
    |--------------------------------------------------------------------------
    | Staff Pimpinan & Superadmin
    |--------------------------------------------------------------------------
    */

    Route::middleware('permission:agenda_requests.inbox.view')->group(function () {

        Route::get('/agenda-masuk', [AgendaRequestController::class, 'index'])->name('agenda-requests.inbox');
        Route::get('/agenda-masuk/cetak', [AgendaRequestController::class, 'printInbox'])->name('agenda-requests.inbox.print');
        Route::get('/agenda-masuk/{agendaRequest}', [AgendaRequestController::class, 'show'])->name('agenda-requests.inbox.show');
        Route::post('/agenda-masuk/{agendaRequest}/teruskan', [AgendaRequestController::class, 'forward'])->name('agenda-requests.forward')->middleware('permission:agenda_requests.forward');
        Route::post('/agenda-masuk/{agendaRequest}/tolak', [AgendaRequestController::class, 'rejectStaff'])->name('agenda-requests.reject-staff')->middleware('permission:agenda_requests.reject');
    });

        // Master Pimpinan
        Route::resource('master-pimpinan', MasterPimpinanController::class)
            ->except(['show'])->middleware('permission:master_pimpinan.manage');

        // Master Jenis Pertemuan
        Route::prefix('jenis-pertemuan')->middleware('permission:meeting_types.manage')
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

        // Master Lokasi
        Route::prefix('lokasi')->middleware('permission:locations.manage')
            ->name('locations.')
            ->controller(LocationController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{location}/edit', 'edit')->name('edit');
                Route::put('/{location}', 'update')->name('update');
                Route::patch('/{location}/status', 'toggleStatus')->name('toggle-status');
            });

    Route::middleware('permission:agenda_requests.own.view')->group(function () {
        Route::get('/agenda-requests', [AgendaRequestController::class, 'index'])->name('agenda-requests.index');
        Route::get('/agenda-requests/create', [AgendaRequestController::class, 'create'])->name('agenda-requests.create')->middleware('permission:agenda_requests.own.create');
        Route::get('/agenda-requests/{agendaRequest}/edit', [AgendaRequestController::class, 'edit'])->name('agenda-requests.edit')->middleware('permission:agenda_requests.own.edit');
        Route::post('/agenda-requests', [AgendaRequestController::class, 'store'])->name('agenda-requests.store')->middleware('permission:agenda_requests.own.create');
        Route::get('/agenda-requests/{agendaRequest}', [AgendaRequestController::class, 'show'])->name('agenda-requests.show');
        Route::put('/agenda-requests/{agendaRequest}', [AgendaRequestController::class, 'update'])->name('agenda-requests.update')->middleware('permission:agenda_requests.own.edit');
        Route::patch('/agenda-requests/{agendaRequest}', [AgendaRequestController::class, 'update'])->middleware('permission:agenda_requests.own.edit');
        Route::delete('/agenda-requests/{agendaRequest}', [AgendaRequestController::class, 'destroy'])->name('agenda-requests.destroy')->middleware('permission:agenda_requests.own.delete');
    });

    Route::middleware('permission:agenda_requests.approval.view')->group(function () {
        Route::get('/persetujuan-agenda', [AgendaRequestController::class, 'index'])->name('agenda-requests.approvals');
        Route::get('/persetujuan-agenda/{agendaRequest}', [AgendaRequestController::class, 'show'])->name('agenda-requests.approvals.show');
        Route::post('/persetujuan-agenda/{agendaRequest}/setujui', [AgendaRequestController::class, 'approve'])->name('agenda-requests.approve');
        Route::post('/persetujuan-agenda/{agendaRequest}/tolak', [AgendaRequestController::class, 'rejectLeader'])->name('agenda-requests.reject-leader')->middleware('permission:agenda_requests.reject');
    });

    Route::middleware('permission:agendas.view')->group(function () {
        Route::get('/agendas', [AgendaController::class, 'index'])->name('agendas.index');
        Route::get('/agendas/{agenda}', [AgendaController::class, 'show'])->name('agendas.show');
        Route::put('/agendas/{agenda}', [AgendaController::class, 'update'])->name('agendas.update')->middleware('permission:agendas.edit');
        Route::patch('/agendas/{agenda}/status', [AgendaController::class, 'status'])->name('agendas.status')->middleware('permission:agendas.status');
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
