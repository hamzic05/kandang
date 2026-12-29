<?php


use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Chickens\ChickenController;
use App\Http\Controllers\Admin\Feed\FeedController;
use App\Http\Controllers\Admin\Flocks\FlockController;
use App\Http\Controllers\Admin\ForgotPasswordController;
use App\Http\Controllers\Admin\Zone\ZoneChickenController;
use App\Http\Controllers\Admin\Houses\HouseController;
use App\Http\Controllers\Admin\Lamp\LampController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\Medicine\MedicineController;
use App\Http\Controllers\Admin\RegisterController;
use App\Http\Controllers\Admin\RegisteredGoogleController;
use App\Http\Controllers\Admin\ResetPasswordController;


Route::get('/', function () {
    return view('welcome');
});


Route::middleware('guest')->group(function () {
    Route::resource('register', RegisterController::class)->only(['index', 'store'])->names([
        'index' => 'register',
        'store' => 'register.store'
    ]);

    Route::get('/register/google', [RegisteredGoogleController::class, 'redirect'])->name('register.google');

    Route::resource('login', LoginController::class)->only(['index', 'store'])->names([
        'index' => 'login',
        'store' => 'login.store'
    ]);

    // Route reset password
    Route::get('/forgot-password', [ForgotPasswordController::class, 'index'])->name('forgot.index');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'store'])->name('forgot.store');
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'create'])
        ->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'store'])
        ->name('password.update');
});

Route::get('/register/google/callback', [RegisteredGoogleController::class, 'callback'])->name('register.google.callback');
Route::post('logout', [DashboardController::class, 'logout'])->name('logout');

Route::prefix('admin')
    ->name('admin.')->middleware('auth')
    ->group(function () {
        Route::resource('dashboard', DashboardController::class);
        //house
        Route::resource('houses', HouseController::class);
        //zone
        Route::get(
            'zones/contiguous/{id}',
            [ZoneChickenController::class, 'contiguous']
        )->name('zones.contiguous');

        Route::patch(
            'zones/changeStatus/{id}/status',
            [ZoneChickenController::class, 'changeStatus']
        )->name('zones.changeStatus');

        Route::get(
            'houses/{house}/zones/contiguous',
            [ZoneChickenController::class, 'contiguous']
        )->name('houses.zones.contiguous');

        Route::post(
            'houses/{house}/zones/contiguous',
            [ZoneChickenController::class, 'additionalZone']
        )->name('houses.zones.additionalZone');

        Route::resource('zones', ZoneChickenController::class);

        //chickens
          Route::resource('chickens', ChickenController::class)->except(['show', 'destroy']);

        //feed
        Route::delete('feed/bulk-destroy', [FeedController::class, 'bulkDestroy'])->name('feed.bulkDestroy');
        Route::resource('feed', FeedController::class);
        //flock
        //Route::resource('flocks', FlockController::class)->except(['show']);
        Route::resource('flocks', FlockController::class);
        //medicine
    
        Route::delete('medicine/bulk-destroy', [MedicineController::class, 'bulkDestroy'])->name('medicine.bulk-destroy');

        Route::resource('medicine', MedicineController::class);

        //Lamp
        Route::resource('lamp', LampController::class);
        Route::get('lamp-status', [LampController::class, 'status'])->name('lamp.status');
        Route::post('lamp-toggle', [LampController::class, 'toggle'])->name('lamp.toggle');
        Route::put('lamp-config', [LampController::class, 'updateConfig'])->name('lamp.config.update');
    });
