<?php

use App\Http\Controllers\BasicController;
use App\Http\Controllers\JamController;
use App\Http\Controllers\RuanganController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MatakuliahController;
use App\Models\Dosen;
use App\Http\Controllers\Auth\LoginController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\HariController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SchedulerController;

// Mendefinisikan rute untuk menampilkan jadwal (index)');

Route::get('/scheduler', [SchedulerController::class, 'schedule'])->name('scheduler.index');


Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');


Route::resource('jadwal', JadwalController::class);


Route::resource('hari', HariController::class);



Route::resource('periode', PeriodeController::class);


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::controller(RuanganController::class)->prefix('ruangan')->group(function(){
    Route::get('', 'index')->name('ruangan');
});

// Route::get('/login', 'Auth\LoginController@showLoginForm')->name('login');

Route::controller(MatakuliahController::class)->prefix('matakuliah')->group(function() {
    Route::get('', 'index')->name('matakuliah');
});

Route::controller(MatakuliahController::class)->prefix('jam')->group(function() {
    Route::get('', 'index')->name('jam');
});

// JAM
Route::get('/jam', [JamController::class, 'index'])->name('jam.index');
Route::get('/jam/create', [JamController::class, 'create'])->name('jam.create');
Route::post('/jam/store', [JamController::class, 'store'])->name('jam.store');
Route::get('/jam/{id}/edit', [JamController::class, 'edit'])->name('jam.edit');
Route::delete('/jam/{id}', [JamController::class, 'destroy'])->name('jam.destroy');
Route::put('/jam/{id}', [JamController::class, 'update'])->name('jam.update');

// Route::resource('datajadwal', DataJadwalController::class);


Route::get('/home', 'HomeController@index')->name('home');
// Route::get('/ruangan', 'RuanganController@index')->name('ruangan.index');
Route::get('/profile', 'ProfileController@index')->name('profile');
Route::put('/profile', 'ProfileController@update')->name('profile.update');

// UNTUK DOSEN
Route::get('/dosen/create', [DosenController::class, 'create'])->name('dosen.create');
Route::post('/dosen', [DosenController::class, 'store'])->name('dosen.store');
Route::get('/dosen/{id}/edit', [DosenController::class, 'edit'])->name('dosen.edit');
Route::put('/dosen/{id}', [DosenController::class, 'update'])->name('dosen.update');

// HARI
Route::get('/hari', [HariController::class, 'index'])->name('hari.index');
Route::get('/hari/create', [HariController::class, 'create'])->name('hari.create');
Route::post('/hari', [HariController::class, 'store'])->name('hari.store');
Route::get('/hari/{id}/edit', [HariController::class, 'edit'])->name('hari.edit');
Route::put('/hari/{id}', [HariController::class, 'update'])->name('hari.update');
Route::delete('/hari/{id}', [HariController::class, 'destroy'])->name('hari.destroy');


//jadwal
// routes/web.php
Route::get('/jadwal', 'JadwalController@index')->name('jadwal.index');

Route::get('/dashboard', [DashboardController::class, 'methodName'])->name('dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/get-data/{category}', [DashboardController::class, 'getData']);
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('your_middleware'); // Check for correct middleware definition

// untuk matakuliah
Route::post('/matakuliah', [MatakuliahController::class, 'store'])->name('matakuliah.store');
Route::get('/matakuliah/{id}/edit', [MatakuliahController::class, 'edit'])->name('matakuliah.edit');
Route::put('/matakuliah/{id}', [MatakuliahController::class, 'update'])->name('matakuliah.update');
Route::delete('/matakuliah/{id}', [MatakuliahController::class, 'destroy'])->name('matakuliah.destroy');





Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/blank', function () {
    return view('blank');
})->name('blank');

Route::get('/dashboard', function () {
    return app(DashboardController::class)->methodName();
})->name('dashboard');

Route::middleware('auth')->group(function() {
    Route::resource('basic', BasicController::class);
    Route::resource('ruangan', RuanganController::class);
    Route::resource('matakuliah', MatakuliahController::class);
    Route::resource('dosen', DosenController::class);
    Route::resource('jams', JamController::class);
});
