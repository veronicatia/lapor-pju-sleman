<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\User\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ResidentController;
use App\Http\Controllers\Admin\ReportCategoryController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\MapController;
use App\Http\Controllers\Admin\ReportStatusController;
use App\Http\Controllers\User\ReportController as UserReportController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\MapDataController;
use Symfony\Component\HttpKernel\Profiler\Profile;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/reports', [UserReportController::class, 'index'])->name('report.index');
Route::get('/report/{code}', [UserReportController::class, 'show'])->name('report.show');

Route::middleware(['auth'])->group(function () {
    Route::get('/take-report', [UserReportController::class, 'take'])->name('report.take');
    Route::get('/preview', [UserReportController::class, 'preview'])->name('report.preview');
    Route::get('/create-report', [UserReportController::class, 'create'])->name('report.create');
    Route::post('/create-report', [UserReportController::class, 'store'])->name('report.store');
    Route::get('/report-success', [UserReportController::class, 'success'])->name('report.success');
    Route::get('/my-report', [UserReportController::class, 'myReport'])->name('report.myreport');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
});

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('resident.dashboard');
})->middleware('auth');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('/resident', ResidentController::class);
        Route::resource('/report-category', ReportCategoryController::class);
        Route::resource('/report', ReportController::class);
        Route::get('/report-status/{reportId}/create', [ReportStatusController::class, 'create'])->name('report-status.create');
        Route::resource('/report-status', ReportStatusController::class);
        Route::get('/report-export', [ReportController::class, 'export'])->name('report.export');
        
    });

//MAP DATA
Route::get('/map/data', [MapDataController::class, 'data'])->name('app.map.data');
Route::get('/map/area-gelap', [MapController::class, 'dataAreaGelap'])
    ->name('admin.map.area');
Route::get('/map/gangguan-pju', [MapController::class, 'dataGangguanPJU'])
    ->name('admin.map.gangguan');
Route::get('/app/map', [MapDataController::class, 'index'])->name('app.map');
Route::get('/admin/map/reports', [MapController::class, 'geojson'])->name('admin.map.reports');
Route::get('/admin/map/data', [MapController::class, 'data'])->name('admin.map.data');
Route::get(
    '/admin/map-data',
    [DashboardController::class, 'mapData']
)->name('admin.map.data');
Route::get(
    '/admin/map-data-pju',
    [DashboardController::class, 'mapDataPJU']
)->name('admin.map.data.pju');
Route::get('/forgot-password', [ForgotPasswordController::class, 'index'])
    ->name('password.request');

Route::post('/forgot-password', [ForgotPasswordController::class, 'send'])
    ->name('password.email');

Route::get('/reset-password/{token}', [ResetPasswordController::class, 'index'])
    ->name('password.reset');

Route::post('/reset-password', [ResetPasswordController::class, 'update'])
    ->name('password.update');

Route::get('/test-db', function () {
    return DB::table('reports')->get();
});

Route::get('/test-map', function () {
    return DB::select("
        SELECT
        id,
        ST_X(ST_Transform(geom,4326)) as lon,
        ST_Y(ST_Transform(geom,4326)) as lat
        FROM reports
    ");
});

Route::view('/offline', 'offline');

Route::post('/check-email', [RegisterController::class, 'checkEmail'])
    ->name('check.email');

