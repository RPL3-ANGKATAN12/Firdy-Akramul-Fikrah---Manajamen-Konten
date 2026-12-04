
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PlatformController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Middleware\EnsureSuperadmin;

/*
|--------------------------------------------------------------------------
| LANDING PAGE
|--------------------------------------------------------------------------
| Halaman pertama yang muncul saat membuka aplikasi.
*/

Route::get('/', function () {

    return view('welcome');
})->name('home');


/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
| Hanya pengguna yang belum login.
*/

Route::middleware('guest')->group(function () {

    // Halaman login lama tetap tersedia
    Route::get('/login', function () {
        return redirect()->route('home', ['login' => 1]);
    })->name('login');

    // Proses login dari popup atau halaman login
    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.submit');
});


/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
| Hanya dapat diakses setelah login.
*/

Route::middleware('auth')->group(function () {

    /*
    | Dashboard
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    /*
    | CRUD Platform
    */
    Route::resource('platforms', PlatformController::class);


    /*
    | CRUD Kategori
    */
    Route::resource('categories', CategoryController::class);


    /*
    | CRUD Transaksi Konten
    */
    Route::resource('contents', ContentController::class);


    /*
    | Update Status Konten
    */
    Route::patch(
        '/contents/{content}/status',
        [ContentController::class, 'updateStatus']
    )->name('contents.update-status');


    /*
    |--------------------------------------------------------------------------
    | KHUSUS SUPERADMIN
    |--------------------------------------------------------------------------
    */

    Route::middleware(EnsureSuperadmin::class)->group(function () {

        Route::get('/employees', [EmployeeController::class, 'index'])
            ->name('employees.index');

        Route::post('/employees', [EmployeeController::class, 'store'])
            ->name('employees.store');

        Route::put('/employees/{employee}', [EmployeeController::class, 'update'])
            ->name('employees.update');

        Route::put(
            '/employees/{employee}/reset-password',
            [EmployeeController::class, 'resetPassword']
        )->name('employees.reset-password');

        Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])
            ->name('employees.destroy');
    });


    /*
    | Logout
    */
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');
});
