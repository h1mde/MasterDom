<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ContractorController;

use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\ApplicationController as CustomerApplicationController;
use App\Http\Controllers\Customer\OfferController as CustomerOfferController;
use App\Http\Controllers\Customer\ReviewController as CustomerReviewController;
use App\Http\Controllers\Customer\ProfileController as CustomerProfileController;

use App\Http\Controllers\Contractor\DashboardController as ContractorDashboardController;
use App\Http\Controllers\Contractor\ProfileController as ContractorProfileController;
use App\Http\Controllers\Contractor\ServiceController as ContractorServiceController;
use App\Http\Controllers\Contractor\PortfolioController as ContractorPortfolioController;
use App\Http\Controllers\Contractor\ApplicationController as ContractorApplicationController;
use App\Http\Controllers\Contractor\OrderController as ContractorOrderController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\SubcategoryController as AdminSubcategoryController;
use App\Http\Controllers\Admin\ContractorController as AdminContractorController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\Admin\AppealController as AdminAppealController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\StatisticsController as AdminStatisticsController;

// Публичные страницы
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/contacts', [PageController::class, 'contacts'])->name('contacts');
Route::get('/contractors', [PageController::class, 'contractors'])->name('contractors');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/how-it-works', [PageController::class, 'howItWorks'])->name('howItWorks');

Route::get('/services/{id}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/contractors/{id}', [ContractorController::class, 'show'])->name('contractors.show');

// Авторизация и регистрация
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

// Личный кабинет заказчика
Route::prefix('customer')->name('customer.')->group(function () {
    Route::get('/', [CustomerDashboardController::class, 'index'])->name('dashboard');

    Route::get('/applications', [CustomerApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/create', [CustomerApplicationController::class, 'create'])->name('applications.create');
    Route::get('/applications/{id}', [CustomerApplicationController::class, 'show'])->name('applications.show');
    Route::get('/applications/{id}/edit', [CustomerApplicationController::class, 'edit'])->name('applications.edit');

    Route::get('/offers/{id}', [CustomerOfferController::class, 'show'])->name('offers.show');
    Route::get('/reviews/create', [CustomerReviewController::class, 'create'])->name('reviews.create');
    Route::get('/profile', [CustomerProfileController::class, 'edit'])->name('profile.edit');
});

// Личный кабинет исполнителя
Route::prefix('contractor')->name('contractor.')->group(function () {
    Route::get('/', [ContractorDashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ContractorProfileController::class, 'edit'])->name('profile.edit');

    Route::get('/services', [ContractorServiceController::class, 'index'])->name('services.index');
    Route::get('/services/create', [ContractorServiceController::class, 'create'])->name('services.create');
    Route::get('/services/{id}/edit', [ContractorServiceController::class, 'edit'])->name('services.edit');

    Route::get('/portfolio', [ContractorPortfolioController::class, 'index'])->name('portfolio.index');
    Route::get('/applications', [ContractorApplicationController::class, 'index'])->name('applications.index');

    Route::get('/orders', [ContractorOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [ContractorOrderController::class, 'show'])->name('orders.show');
});

// Административная панель
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [AdminCategoryController::class, 'create'])->name('categories.create');
    Route::get('/categories/{id}/edit', [AdminCategoryController::class, 'edit'])->name('categories.edit');

    Route::get('/subcategories', [AdminSubcategoryController::class, 'index'])->name('subcategories.index');
    Route::get('/subcategories/create', [AdminSubcategoryController::class, 'create'])->name('subcategories.create');
    Route::get('/subcategories/{id}/edit', [AdminSubcategoryController::class, 'edit'])->name('subcategories.edit');

    Route::get('/contractors', [AdminContractorController::class, 'index'])->name('contractors.index');
    Route::get('/contractors/{id}', [AdminContractorController::class, 'show'])->name('contractors.show');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{id}', [AdminUserController::class, 'show'])->name('users.show');
    Route::get('/users/{id}/edit', [AdminUserController::class, 'edit'])->name('users.edit');

    Route::get('/applications', [AdminApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/{id}', [AdminApplicationController::class, 'show'])->name('applications.show');

    Route::get('/appeals', [AdminAppealController::class, 'index'])->name('appeals.index');
    Route::get('/appeals/{id}', [AdminAppealController::class, 'show'])->name('appeals.show');

    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::get('/reviews/{id}', [AdminReviewController::class, 'show'])->name('reviews.show');

    Route::get('/statistics', [AdminStatisticsController::class, 'index'])->name('statistics.index');
});
