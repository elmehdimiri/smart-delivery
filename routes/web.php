<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EntrepriseController as AdminEntrepriseController;
use App\Http\Controllers\Admin\LivraisonController as AdminLivraisonController;
use App\Http\Controllers\Admin\LivreurController as AdminLivreurController;
use App\Http\Controllers\Admin\StatistiqueController as AdminStatistiqueController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Client\DashboardController as ClientDashboardController;
use App\Http\Controllers\Client\LivraisonController as ClientLivraisonController;
use App\Http\Controllers\Client\NotificationController as ClientNotificationController;
use App\Http\Controllers\Client\ProfileController as ClientProfileController;
use App\Http\Controllers\Entreprise\DashboardController as EntrepriseDashboardController;
use App\Http\Controllers\Entreprise\LivraisonController as EntrepriseLivraisonController;
use App\Http\Controllers\Livreur\DashboardController as LivreurDashboardController;
use App\Http\Controllers\Livreur\LivraisonController as LivreurLivraisonController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tracking', [TrackingController::class, 'form'])->name('tracking.form');
Route::get('/tracking/{code_suivi}/latest', [TrackingController::class, 'latest'])->name('tracking.latest');
Route::get('/tracking/{code_suivi}', [TrackingController::class, 'show'])->name('tracking.show');

Route::get('/dashboard', function () {
    return redirect(auth()->user()->dashboardRoute());
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
        Route::resource('users', AdminUserController::class)->except(['create', 'store']);
        Route::resource('entreprises', AdminEntrepriseController::class)->only(['index', 'show', 'edit', 'update']);
        Route::resource('livreurs', AdminLivreurController::class)->only(['index', 'show', 'edit', 'update']);
        Route::get('/livraisons', [AdminLivraisonController::class, 'index'])->name('livraisons.index');
        Route::get('/livraisons/{livraison}', [AdminLivraisonController::class, 'show'])->name('livraisons.show');
        Route::patch('/livraisons/{livraison}/status', [AdminLivraisonController::class, 'updateStatus'])->name('livraisons.update-status');
        Route::get('/statistiques', [AdminStatistiqueController::class, 'index'])->name('statistiques.index');
    });

Route::middleware(['auth', 'entreprise'])
    ->prefix('entreprise')
    ->name('entreprise.')
    ->group(function () {
        Route::get('/dashboard', EntrepriseDashboardController::class)->name('dashboard');
        Route::resource('livraisons', EntrepriseLivraisonController::class);
    });

Route::middleware(['auth', 'livreur'])
    ->prefix('livreur')
    ->name('livreur.')
    ->group(function () {
        Route::get('/dashboard', LivreurDashboardController::class)->name('dashboard');
        Route::get('/livraisons', [LivreurLivraisonController::class, 'index'])->name('livraisons.index');
        Route::get('/livraisons/{livraison}', [LivreurLivraisonController::class, 'show'])->name('livraisons.show');
        Route::patch('/livraisons/{livraison}/status', [LivreurLivraisonController::class, 'updateStatus'])->name('livraisons.update-status');
        Route::post('/livraisons/{livraison}/position', [LivreurLivraisonController::class, 'updatePosition'])->name('livraisons.update-position');
        Route::get('/livraisons/{livraison}/latest-position', [LivreurLivraisonController::class, 'latestPosition'])->name('livraisons.latest-position');
    });

Route::middleware(['auth', 'client'])
    ->prefix('client')
    ->name('client.')
    ->group(function () {
        Route::get('/dashboard', ClientDashboardController::class)->name('dashboard');
        Route::get('/livraisons', [ClientLivraisonController::class, 'index'])->name('livraisons.index');
        Route::get('/livraisons/{livraison}', [ClientLivraisonController::class, 'show'])->name('livraisons.show');
        Route::get('/notifications', [ClientNotificationController::class, 'index'])->name('notifications.index');
        Route::patch('/notifications/{notification}/read', [ClientNotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::patch('/notifications/read-all', [ClientNotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
        Route::get('/profil', [ClientProfileController::class, 'show'])->name('profile.show');
    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
