<?php
use App\Http\Controllers\admin\CategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\admin\LoginController as AdminLoginController;
use App\Http\Controllers\admin\SubcategoryController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\AdminContoller;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\admin\PaymentsController as AdminPaymentsController;
use App\Http\Controllers\PaymentController ;
use App\Http\Controllers\admin\OrderController as AdminOrderController;
use Illuminate\Types\Relations\Role;
use App\Http\Controllers\PayPalController;

Route::get('/', function () {
    return view('welcome');
});

// Customer routes
Route::view('navbar','navbar');
Route::get('shop', [ProductController::class, 'showPro'])->name('shop');
Route::get('/home', [ProductController::class, 'showProducts'])->name('home');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

// add to cart 
Route::get('/cart', [CartController::class, 'viewCart'])->name('cart.view');
Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'removeFromCart'])->name('cart.remove');
Route::get('/cart/count', [CartController::class, 'getCartCount'])->name('cart.count');


 
//checkout 
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');





Route::post('/paypal/create-order', [PayPalController::class, 'createOrder'])->name('paypal.create');
Route::post('/paypal/capture-order', [PayPalController::class, 'captureOrder']);

Route::get('/payment/success', function() {
    return view('payment.success');
})->name('payment.success');

Route::get('/payment/cancel', function() {
    return view('payment.cancel');
})->name('payment.cancel');






//order confimation
Route::get('/order/confirmation/{order}', [OrderController::class, 'confirmation'])->name('order.confirmation');
Route::get('order/details', [OrderController::class, 'showOrders'])->name('order.details');
Route::get('/order/{order}/track', [OrderController::class, 'trackOrder'])->name('order.track');

// Payment routes
Route::get('/payments/create/{order}', [PaymentController::class, 'create'])->name('payments.create');
Route::post('/payments/store', [PaymentController::class, 'store'])->name('payments.store');

// Route for order confirmation (optional, for success redirection)
Route::get('/payment/confirmation/{orderId}', [PaymentController::class, 'confirmationpayments'])->name('payment.confirmation');


// Guest Middleware for Unauthenticated Users
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.process');
    Route::get('/register', [LoginController::class, 'showRegister'])->name('register');
    Route::post('/register', [LoginController::class, 'register'])->name('register.process');
});

// Admin routes
Route::group(['prefix' => 'admin'], function () {

    // Guest Middleware (For unauthenticated admin users)
    Route::group(['middleware' => 'admin.guest'], function () {
        Route::get('login', [AdminLoginController::class, 'index'])->name('admin.login');
        Route::post('authenticate', [AdminLoginController::class, 'authenticate'])->name('admin.authenticate');
    });

    // Authenticated Middleware (For authenticated admin users)
    Route::group(['middleware' => 'admin.auth'], function () {
        Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('userslist', [AdminDashboardController::class, 'usersList'])->name('admin.userslist');
        Route::view('home', 'admin.home')->name('admin.home');
        Route::view('user', 'admin.user')->name('admin.user');
   
    // customer 
        Route::get('/customers', [AdminContoller::class, 'showCustomers'])->name('admin.customers');
        Route::post('/update/{id}', [AdminContoller::class, 'updateCustomer'])->name('update');
        Route::get('edit/{id}', [AdminContoller::class, 'editCustomer'])->name('admin.edit');
        Route::post('customers/delete/{id}', [AdminContoller::class, 'deleteCustomer'])->name('delete');


        Route::get('logout', [AdminLoginController::class, 'logout'])->name('admin.logout');


        // category Routes
        Route::get('categories/create', [CategoryController::class, 'create'])->name('admin.categories.create');
        Route::post('categories/store', [CategoryController::class, 'store'])->name('admin.categories.store');
        Route::get(uri: 'categories/list', action: [CategoryController::class, 'CategoryList'])->name('admin.categories.list');

        Route::get(uri: 'edit', action: [CategoryController::class, 'edit'])->name('admin.categories.edit');
        Route::get(uri: 'delete', action: [CategoryController::class, 'delete'])->name('admin.categories.delete');
        Route::post(uri: 'update',action: [CategoryController::class,'update'])->name('admin.categories.update');
        Route::post('/user-status', [CategoryController::class, 'updateStatus'])->name('admin.categories.user-status');



         // subcategory Routes
        Route::get('subcategories/create', [SubcategoryController::class, 'create'])->name('admin.subcategories.create');
        Route::post('subcategories/store', [SubcategoryController::class, 'store'])->name('admin.subcategories.store');
        Route::get(uri: 'subcategories/list', action: [SubcategoryController::class, 'subcategoryList'])->name('admin.subcategories.list');

        Route::get(uri: 'subedit', action: [SubcategoryController::class, 'edit'])->name('admin.subcategories.subedit');
        Route::get(uri: 'subdelete', action: [SubcategoryController::class, 'delete'])->name('admin.subcategories.subdelete');
        Route::post(uri: 'subupdate',action: [SubcategoryController::class,'update'])->name('admin.subcategories.subupdate');
        Route::post('subuser-status', [SubcategoryController::class, 'updateStatus'])->name('admin.subcategories.subuser-status');



        //product routes
        Route::get('products/create', [ProductController::class, 'create'])->name('admin.products.create');
        Route::post('products/store', [ProductController::class, 'store'])->name('admin.products.store');
        Route::get('products/list', [ProductController::class, 'ProductList'])->name('admin.products.list');

        Route::get(uri: 'prodedit', action: [ProductController::class, 'edit'])->name('admin.products.prodedit');
        Route::post(uri: 'proddelete', action: [ProductController::class, 'delete'])->name('admin.products.proddelete');
        Route::post('/produpdate', [ProductController::class, 'update'])->name('admin.products.produpdate');

 
//orders
Route::get('orders', [AdminOrderController::class, 'adminOrders'])->name('admin.orders');
Route::get('orders/{order}', [AdminOrderController::class, 'adminOrderDetails'])->name('admin.orders.details');
Route::patch('order/{order}/update-status', [AdminOrderController::class, 'updateStatus'])->name('admin.updateStatus');



//Payments
// Route::resource('admin/payments', PaymentController::class);
Route::get('payments',[AdminPaymentsController::class,'index'])->name('admin.payments');
// Route::post('/admin/update-payment-status', [PaymentController::class, 'updateStatus']);
Route::get('/admin/payments', [AdminPaymentsController::class, 'showOrders'])->name('admin.payments');
Route::post('/admin/update-payment-status', [AdminPaymentsController::class, 'updatePaymentStatus']);







    });

});
