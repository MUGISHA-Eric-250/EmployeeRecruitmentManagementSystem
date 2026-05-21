<?php 
use Illuminate\Support\Facades\Route; 
use App\Http\Controllers\Auth\LoginController; 
use App\Http\Controllers\JobPositionController; 
use App\Http\Controllers\ApplicantController; 
use App\Http\Controllers\MarkController; 
use App\Http\Controllers\ReportController; 
Route::middleware('guest')->group(function () { 
    Route::get('/', [LoginController::class, 'showLoginForm'])->name('login'); 
    Route::post('/login', [LoginController::class, 'login'])->name('login.post'); 
}); 
Route::middleware('auth.session')->group(function () { 
    Route::get('/dashboard', function() { return view('dashboard'); })->name('dashboard'); 
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout'); 
    Route::resource('jobpositions', JobPositionController::class)->only(['index', 'create', 'store']); 
    Route::resource('applicants', ApplicantController::class)->only(['index', 'create', 'store']); 
    Route::resource('marks', MarkController::class); 
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index'); 
}); 
