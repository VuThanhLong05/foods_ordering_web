<?php

use App\Http\Controllers\Admin\AdminChatController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FoodItemController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Client\CartController;
use App\Http\Controllers\Client\CheckoutController;
use App\Http\Controllers\Client\ClientChatController;
use App\Http\Controllers\Client\ClientController;
use App\Http\Controllers\Client\ClientReviewController;
use App\Http\Controllers\Client\OrderClientController;
use App\Http\Controllers\Client\OrderNotificationController;
use App\Http\Controllers\Client\PaymentController;
use App\Http\Middleware\EnsureGuestCookie;
use App\Models\OrderNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;








// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {

    Route::get('/', [DashboardController::class, 'dashboard'])->name('dashboard');

    Route::prefix('chat')->name('chat.')->group(function () {
        Route::get('/', [AdminChatController::class, 'index'])->name('index');
        Route::get('{conversation}', [AdminChatController::class, 'show'])->name('show');
        Route::post('send', [AdminChatController::class, 'send'])->name('send');
        Route::delete('/conversations/{conversation}', [AdminChatController::class, 'destroy'])->name('destroy');
    });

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
        Route::put('/update/{id}', [FoodItemController::class, 'update'])->name('update');
        Route::get('/show/{id}', [FoodItemController::class, 'show'])->name('show');
        Route::get('/deleted-food-items/', [FoodItemController::class, 'deleted'])->name('deleted');
        Route::delete('/force-delete/{id}', [FoodItemController::class, 'forceDelete'])->name('forceDelete');
        Route::patch('/restore/{id}', [FoodItemController::class, 'restore'])->name('restore');
    });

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

    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/show/{id}', [UserController::class, 'show'])->name('show');
        Route::get('/listSoftDeletes', [UserController::class, 'listSoftDeletes'])->name('listSoftDeletes');
        Route::get('/restore/{id}', [UserController::class, 'restore'])->name('restore');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/store', [UserController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [UserController::class, 'destroy'])->name('destroy');
        Route::delete('/force-delete/{id}', [UserController::class, 'forceDelete'])->name('forceDelete');
    });

    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'profile'])->name('profile');
        Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
        Route::put('/update', [ProfileController::class, 'update'])->name('update');
    });

    Route::prefix('customer')->name('customer.')->group(function () {
        Route::get('/', [CustomerController::class, 'index'])->name('index');
        Route::get('/show/{id}', [CustomerController::class, 'show'])->name('show');
    });
    Route::prefix('order')->name('order.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::post('store/', [OrderController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [OrderController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [OrderController::class, 'update'])->name('update');
        Route::get('/show/{id}', [OrderController::class, 'show'])->name('show');
        Route::get('/deleted-order/', [OrderController::class, 'deleted'])->name('deleted');

        // Route::get('/deleted-order/', [OrderController::class, 'deleted'])->name('deleted');
        // Route::delete('/force-delete/{id}', [OrderController::class, 'forceDelete'])->name('forceDelete');

        //Order Items
        Route::prefix('order-items')->name('orderItems.')->group(function () {
            Route::put('/update-items/{id}', [OrderController::class, 'updateItems'])->name('updateItems');
            Route::delete('/delete-Items/{id}', [OrderController::class, 'deleteItems'])->name('deleteItems');
            Route::post('/createItems/{id}', [OrderController::class, 'createItems'])->name('createItems');
            Route::get('/food-items-by-category/{id}', [OrderController::class, 'getFoodItemsByCategory'])->name('getFoodItemsByCategory');
        });
    });
});

Route::get('/notifications/unread-count', function (Request $request) {

    if (Auth::check()) {
        return OrderNotification::where('user_id', Auth::id())->whereNull('read_at')->count();
    }

    $guestCookie = $request->cookie('guest_cookie');
    if (!$guestCookie) return 0;

    return OrderNotification::where('guest_cookie', $guestCookie)->whereNull('read_at')->count();
});

Route::prefix('notifications')->group(function () {
    Route::get('/', [OrderNotificationController::class, 'index']);
    Route::post('{id}/read', [OrderNotificationController::class, 'markRead']);
});

// Client
Route::prefix('/')->name('client.')->group(function () {

    // Chat Routes (Public/Guest accessible)
    Route::prefix('/chat')->middleware([EnsureGuestCookie::class])->name('chat.')->group(function () {
        Route::get('/history', [ClientChatController::class, 'history'])->name('history');
        Route::post('/send', [ClientChatController::class, 'send'])->name('send');
        Route::get('/orders', [ClientChatController::class, 'getOrders'])->name('orders');
    });

    Route::get('/', [ClientController::class, 'home'])->name('home');
    Route::get('/menuFoodItem', [ClientController::class, 'getMenuFoodItem'])->name('menuFoodItem');
    Route::get('/search', [ClientController::class, 'search'])->name('search');
    Route::get('food-items/{slug}', [ClientController::class, 'detailFoodItem'])->name('detailFoodItem');
    Route::get('live-search', [ClientController::class, 'liveSearch'])->name('liveSearch');
    Route::get('profile', [ClientController::class, 'profile'])->name('profile');
    Route::put('update-profile', [ClientController::class, 'updateProfile'])->name('updateProfile');


    Route::prefix('cart')->middleware([EnsureGuestCookie::class])->name('cart.')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('index');
        Route::post('/add', [CartController::class, 'add'])->name('add');
        Route::put('/item/{id}', [CartController::class, 'update'])->name('update');
        Route::delete('/item/{id}', action: [CartController::class, 'delete'])->name('delete');
        Route::delete('/clear', [CartController::class, 'clear'])->name('clear');
    });

    Route::prefix('checkout')->name('checkout.')->group(function () {
        Route::get('/', [CheckoutController::class, 'index'])->name('index');
        Route::post('/promotion-code-check', [CheckoutController::class, 'promotionCodeCheck'])->name('promotionCodeCheck');
        Route::post('/store', [CheckoutController::class, 'store'])->name('store');
    });

    Route::prefix('order')->middleware([EnsureGuestCookie::class])->name('order.')->group(function () {
        Route::get('/', [OrderClientController::class, 'index'])->name('index');
        Route::get('/{id}', [OrderClientController::class, 'show'])->name('show');
        Route::put('/orders/{id}/cancel', [OrderClientController::class, 'cancel'])->name('cancel');
        Route::post('/orders/{id}/reorder', [OrderClientController::class, 'reorder'])->name('reorder');
    });
    Route::prefix('review')->middleware([EnsureGuestCookie::class])->name('review.')->group(function () {
        Route::post('/{id}', [ClientReviewController::class, 'store'])->name('store');
        Route::post('/like/{id}', [ClientReviewController::class, 'toggleLike'])->name('toggleLike');
    });


    Route::get('/payment/vnpay/return', [PaymentController::class, 'vnpayReturn'])->name('payment.vnpay.return');
    Route::get('/payment/vnpay/{order}', [PaymentController::class, 'vnpay'])->name('payment.vnpay');
});

require __DIR__ . '/auth.php';
