<?php

use App\Http\Controllers\AiStudioController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClientWebsiteController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\ContentWorkflowController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublicSiteController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Root Gate — Always require Admin ID & Password before opening website
|--------------------------------------------------------------------------
*/
Route::get('/', function (\Illuminate\Http\Request $request) {
    if (Auth::check()) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    return redirect()->route('login');
})->name('home');

/*
|--------------------------------------------------------------------------
| Single Admin Authentication (Public Signup Disabled)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Protected Single-Admin Workspace & Studio Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/architecture', [DashboardController::class, 'architecture'])->name('architecture');

    // Internal Showcase Preview (Authenticated Only)
    Route::get('/showcase', [PublicSiteController::class, 'home'])->name('showcase');
    Route::get('/site/{slug}', [PublicSiteController::class, 'show'])->name('public.show');

    // Client Websites Management (Full CRUD + Fullscreen Preview + HTML Export)
    Route::resource('clients', ClientWebsiteController::class);
    Route::get('/clients/{client}/preview', [ClientWebsiteController::class, 'preview'])->name('clients.preview');
    Route::get('/clients/{client}/download', [ClientWebsiteController::class, 'download'])->name('clients.download');

    // AI Website Maker Section
    Route::prefix('website-maker')->name('ai-studio.')->group(function () {
        Route::get('/', [AiStudioController::class, 'index'])->name('index');
        Route::post('/generate', [AiStudioController::class, 'generate'])->name('generate');
        Route::post('/api-keys', [AiStudioController::class, 'saveApiKeys'])->name('api-keys');
        Route::get('/{generation}/preview', [AiStudioController::class, 'preview'])->name('preview');
        Route::post('/{generation}/save-client', [AiStudioController::class, 'saveToClient'])->name('save-client');
        Route::post('/{generation}/publish-content', [AiStudioController::class, 'publishToContent'])->name('publish-content');
        Route::get('/{generation}/download', [AiStudioController::class, 'download'])->name('download');
        Route::delete('/{generation}', [AiStudioController::class, 'destroy'])->name('destroy');
    });

    // Website Content CRUD + CSV Export
    Route::get('/contents/export', [ContentController::class, 'export'])->name('contents.export');
    Route::resource('contents', ContentController::class);

    // Editorial Workflow Transitions
    Route::prefix('contents/{content}/workflow')->name('contents.workflow.')->group(function () {
        Route::post('/submit', [ContentWorkflowController::class, 'submit'])->name('submit');
        Route::post('/approve', [ContentWorkflowController::class, 'approve'])->name('approve');
        Route::post('/publish', [ContentWorkflowController::class, 'publish'])->name('publish');
        Route::post('/reject', [ContentWorkflowController::class, 'reject'])->name('reject');
        Route::post('/archive', [ContentWorkflowController::class, 'archive'])->name('archive');
        Route::post('/restore', [ContentWorkflowController::class, 'restore'])->name('restore');
    });

    // Category Taxonomy CRUD
    Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);
});
