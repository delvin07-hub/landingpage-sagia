<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\BusinessSectorController as AdminBusinessSectorController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MissionController;
use App\Http\Controllers\Admin\PortofolioController as AdminPortofolioController;
use App\Http\Controllers\Admin\ServicePortfolioController;
use App\Http\Controllers\Admin\SubsidiaryController;
use App\Http\Controllers\Admin\TeamMemberController as AdminTeamMemberController;
use App\Http\Controllers\Admin\VisionController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\BusinessSectorController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PortofolioController;
use App\Http\Controllers\TeamMemberController;
use App\Http\Controllers\VisionMissionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');

Route::get('/bisnis-kami', [BusinessSectorController::class, 'index'])->name('business-sectors.index');
Route::get('/bisnis-kami/{id}', [BusinessSectorController::class, 'show'])->name('business-sectors.show');

Route::get('/team/{teamMember}', [TeamMemberController::class, 'show'])->name('team-members.show');

Route::get('/visi-misi', [VisionMissionController::class, 'index'])->name('vision-mission.index');

Route::get('/sitemap.xml', function () {
    $urls = [
        route('home'),
        route('about'),
        route('business-sectors.index'),
        route('vision-mission.index'),
        route('contact.index'),
        route('portofolio.index'),
    ];

    return response()->view('sitemap', compact('urls'))->header('Content-Type', 'application/xml');
});

Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/portofolio', [PortofolioController::class, 'index'])->name('portofolio.index');
Route::get('/portofolio/{slug}', [PortofolioController::class, 'show'])->name('portofolio.show');

// ── Auth ────────────────────────────────────────────────────────────────
Route::get('/admin/login', [LoginController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [LoginController::class, 'store'])->name('admin.login.store');
Route::post('/admin/logout', [LoginController::class, 'destroy'])->name('admin.logout');

Route::get('/admin/forgot-password', [ForgotPasswordController::class, 'create'])->name('admin.password.request');
Route::post('/admin/forgot-password', [ForgotPasswordController::class, 'store'])->name('admin.password.email');
Route::get('/admin/reset-password/{token}', [ResetPasswordController::class, 'create'])->name('admin.password.reset');
Route::post('/admin/reset-password', [ResetPasswordController::class, 'store'])->name('admin.password.update');

// ── Admin Dashboard ─────────────────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('portofolios', AdminPortofolioController::class);
    Route::delete('portofolio-images/{image}', [AdminPortofolioController::class, 'destroyImage'])->name('portofolios.images.destroy');
    Route::resource('service-portfolios', ServicePortfolioController::class);
    Route::delete('service-portfolio-images/{image}', [ServicePortfolioController::class, 'destroyImage'])->name('service-portfolios.images.destroy');
    Route::resource('business-sectors', AdminBusinessSectorController::class);
    Route::resource('subsidiaries', SubsidiaryController::class);
    Route::resource('team-members', AdminTeamMemberController::class);

    Route::get('visions/edit', [VisionController::class, 'edit'])->name('visions.edit');
    Route::put('visions', [VisionController::class, 'update'])->name('visions.update');

    Route::resource('missions', MissionController::class)->except(['show']);

    Route::get('company-profile/edit', [CompanyProfileController::class, 'edit'])->name('company-profile.edit');
    Route::put('company-profile', [CompanyProfileController::class, 'update'])->name('company-profile.update');

    Route::get('contact-messages', [ContactMessageController::class, 'index'])->name('contact-messages.index');
    Route::get('contact-messages/{contactMessage}', [ContactMessageController::class, 'show'])->name('contact-messages.show');
    Route::patch('contact-messages/{contactMessage}/mark-as-read', [ContactMessageController::class, 'markAsRead'])->name('contact-messages.mark-as-read');
    Route::delete('contact-messages/{contactMessage}', [ContactMessageController::class, 'destroy'])->name('contact-messages.destroy');
});
