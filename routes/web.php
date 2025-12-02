<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\FoodItemController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PromotionController;
>>>>>>> routes/web.php

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin
Route::prefix('admin')->middleware('auth')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Category
    Route::prefix('category')->name('category.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::get('/listSoftDeletes', [CategoryController::class, 'listSoftDeletes'])->name('listSoftDeletes');
        Route::get('/restore/{id}', [CategoryController::class, 'restore'])->name('restore');
        Route::get('/create', [CategoryController::class, 'create'])->name('create');
        Route::post('/store', [CategoryController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [CategoryController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [CategoryController::class, 'destroy'])->name('destroy');
        Route::delete('/admin/force-delete/{id}', [CategoryController::class, 'forceDelete'])->name('forceDelete');
    });

    Route::prefix('food-items')->name('food_items.')->group(function () {
        Route::get('/', [FoodItemController::class, 'index'])->name('index');
        Route::post('store/', [FoodItemController::class, 'store'])->name('store');
        Route::delete('destroy/{id}', [FoodItemController::class, 'destroy'])->name('destroy');
        Route::get('/create', [FoodItemController::class, 'create'])->name('create');
        Route::get('/edit/{id}', [FoodItemController::class, 'edit'])->name('edit');
        Route::put('/{id}', [FoodItemController::class, 'update'])->name('update');
        Route::get('/show/{slug}', [FoodItemController::class, 'show'])->name('show');
        Route::get('/deleted-food-items/',[FoodItemController::class,'deleted'])->name('deleted');
        Route::delete('/force-delete/{id}', [FoodItemController::class, 'forceDelete'])->name('forceDelete');
        Route::patch('/restore/{id}', [FoodItemController::class, 'restore'])->name('restore');

    Route::prefix('promotion')->name('promotion.')->group(function () {
        Route::get('/', [PromotionController::class, 'index'])->name('index');
        Route::get('/show/{id}', [PromotionController::class, 'show'])->name('show');
        Route::get('/listSoftDeletes', [PromotionController::class, 'listSoftDeletes'])->name('listSoftDeletes');
        Route::get('/restore/{id}', [PromotionController::class, 'restore'])->name('restore');
        Route::get('/create', [PromotionController::class, 'create'])->name('create');
        Route::post('/store', [PromotionController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [PromotionController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [PromotionController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [PromotionController::class, 'destroy'])->name('destroy');
        Route::delete('/force-delete/{id}', [PromotionController::class, 'forceDelete'])->name('forceDelete');

    });
});

require __DIR__ . '/auth.php';
