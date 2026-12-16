<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\MealPlanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ShoppingItemController;
use App\Http\Controllers\PantryController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Menu makanan & resep
    Route::resource('recipes', RecipeController::class);

    // Meal planner mingguan
    Route::get('/meal-planner', [MealPlanController::class, 'index'])->name('meal-plans.index');
    Route::post('/meal-planner', [MealPlanController::class, 'store'])->name('meal-plans.store');
    Route::get('/meal-planner/{mealPlan}/edit', [MealPlanController::class, 'edit'])->name('meal-plans.edit');
    Route::put('/meal-planner/{mealPlan}', [MealPlanController::class, 'update'])->name('meal-plans.update');
    Route::patch('/meal-planner/{mealPlan}/toggle', [MealPlanController::class, 'toggle'])->name('meal-plans.toggle');
    Route::delete('/meal-planner/{mealPlan}', [MealPlanController::class, 'destroy'])->name('meal-plans.destroy');

    // My Pantry
    Route::resource('pantry', PantryController::class)->except('show');

    // Daftar belanja
    Route::get('/belanja', [ShoppingItemController::class, 'index'])->name('shopping.index');
    Route::post('/belanja', [ShoppingItemController::class, 'store'])->name('shopping.store');
    Route::post('/belanja/generate', [ShoppingItemController::class, 'generate'])->name('shopping.generate');
    Route::post('/belanja/catat-pengeluaran', [ShoppingItemController::class, 'recordExpense'])->name('shopping.record-expense');
    Route::get('/belanja/{shoppingItem}/edit', [ShoppingItemController::class, 'edit'])->name('shopping.edit');
    Route::put('/belanja/{shoppingItem}', [ShoppingItemController::class, 'update'])->name('shopping.update');
    Route::patch('/belanja/{shoppingItem}/toggle', [ShoppingItemController::class, 'toggle'])->name('shopping.toggle');
    Route::delete('/belanja/{shoppingItem}', [ShoppingItemController::class, 'destroy'])->name('shopping.destroy');

    // Pengeluaran
    Route::resource('expenses', ExpenseController::class)->except('show');

    // Laporan PDF
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/rencana-menu', [ReportController::class, 'mealPlan'])->name('reports.meal-plan');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class)->except('show');
        Route::resource('categories', CategoryController::class)->except('show');
        Route::get('/laporan', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/pengguna', [AdminReportController::class, 'users'])->name('reports.users');
        Route::get('/laporan/resep', [AdminReportController::class, 'recipes'])->name('reports.recipes');
    });
});
