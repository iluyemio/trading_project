<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Blog;
use App\Http\Controllers\Dashboard;
use App\Http\Controllers\DepositController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\TradeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;



Route::get('/clear-cache', function () {
    Artisan::call('route:clear');
    return '✅ Route cache cleared!';
});




// Public routes
Route::get('/', [Blog::class, 'homePage']);
Route::get('/about', [Blog::class, 'aboutPage']);
Route::get('/pricing', [Blog::class, 'pricePage']);
Route::get('/alphafoliox/blog', [Blog::class, 'blogPage']);
Route::get('/single-blog', [Blog::class, 'singleBlogPage']);
Route::get('/contact', [Blog::class, 'contactPage']);

Route::get('registration', [AuthController::class, 'createRegPage']);
Route::get('sign-in', [AuthController::class, 'createLoginPage'])->name('login');
Route::get('forgot-password', [AuthController::class, 'forgetPwdPage'])->name('forgetPwdPage');




Route::get('/forgot-password', [AuthController::class, 'forgetPwdPage'])
    // ->middleware('guest')
    ->name('password.request');

Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])
    // ->middleware('guest')
    ->name('password.email');

// Reset Password Routes
Route::get('/reset-password', [AuthController::class, 'showResetPasswordForm'])
    // ->middleware('guest')
    ->name('password.reset');

Route::post('/reset-password', [AuthController::class, 'resetPassword'])
    // ->middleware('guest')
    ->name('password.update');


Route::get('/admin/registration',[ AdminController::class, 'adminReg']);
Route::get('/admin-login',[ AdminController::class, 'adminLogin']);


Route::post('/register', [AuthController::class, 'create'])->name('register');
Route::post('/login', [AuthController::class, 'login']);


// Route::get('update-trade', [TradeController::class, 'checkExpiry']);

// Protected routes for authenticated users only
Route::middleware(['auth'])->group(function () {

    // Logout (session-based)
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard pages
    Route::get('dashboard/index', [Dashboard::class, 'dashboardPage']);
    Route::get('dashboard/trading/view', [Dashboard::class, 'tradingViewPage']);
    Route::get('dashboard/profile', [Dashboard::class, 'profilePage']);
    Route::get('dashboard/deposit', [Dashboard::class, 'depositPage']);
    Route::get('dashboard/withdraw', [Dashboard::class, 'withdrawPage']);
    Route::get('dashboard/trade/plan', [Dashboard::class, 'tradePlanPage']);
    
    

    // Profile & transactions
    Route::post('/profile/update', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::post('/withdrawal/submit', [TradeController::class, 'withdraw'])->name('withdrawal.submit');
    Route::post('/deposit/submit', [TradeController::class, 'deposit'])->name('deposit.submit');
    Route::post('/trades', [TradeController::class, 'store'])->name('trades.store');
    Route::get('/trades', [TradeController::class, 'getUserTrades'])->name('trades.user');


    // Admin
    Route::get('/dashboard/admin/index', [Dashboard::class, 'AdminDashboardPage']);
    Route::get('/dashboard/admin/accounts', [Dashboard::class, 'adminPaymentPage']);
    
        Route::get('/dashboard/admin/add_funds', [Dashboard::class, 'addFunds']);
 Route::get('/dashboard/admin/all-deposits', [DepositController::class, 'AdminDeposits'])->name('admin.all-deposits');
 
 
 
 
// payments
 Route::get('/payment-methods', [PaymentMethodController::class, 'index'])->name('payment-methods.get');
    Route::post('/payment-methods', [PaymentMethodController::class, 'store']);
    Route::get('/payment-methods/{id}', [PaymentMethodController::class, 'show']);
    Route::put('/payment-methods/{id}', [PaymentMethodController::class, 'update']);
    Route::delete('/payment-methods/{id}', [PaymentMethodController::class, 'destroy']);

Route::post('/upload-documents', [AuthController::class, 'uploadDocuments'])->name('upload.documents');
    Route::get('/dashboard/admin/user-management', [Dashboard::class, 'userManagement']);
Route::patch('/admin/users/{user}/suspend', [Dashboard::class, 'suspendUser'])->name('users.suspend');
    Route::patch('/admin/users/{user}/activate', [Dashboard::class, 'activate'])->name('users.activate');
    Route::patch('/admin/users/{user}/restore', [Dashboard::class, 'restoreUser'])->name('users.restore');
    //  Route::patch('/admin/{user}/activate', [Dashboard::class, 'activate'])->name('admin.users.activate');
    Route::delete('/admin/users/{user}', [Dashboard::class, 'deleteUser'])->name('users.destroy');
      Route::get('/admin/users', [Dashboard::class, 'userManagement'])->name('admin.users');


 
 Route::get('/dashboard/admin/trades', [Dashboard::class, 'allTrades'])->name('admin.trades.all');
    Route::patch('/admin/trades/{trade}/profit', [Dashboard::class, 'updateProfit'])->name('admin.trades.update-profit');
    
    
    // Wallet Update
    Route::post('/wallet/update', [Dashboard::class, 'updateWallet'])->name('admin.wallet.update');
    
     Route::get('/wallet/transactions', [Dashboard::class, 'getTransactionsForAddFundsForAdmin'])->name('admin.wallet.transactions');
     
     
      Route::post('/deposit/submit', [DepositController::class, 'submitDeposit'])
        ->name('deposit.submit');
    
    // Route for getting payment methods
    Route::get('/payment-methods', [DepositController::class, 'getPaymentMethods'])
        ->name('payment-methods.get');
    
    // Optional: Route for viewing deposit history
    Route::get('/deposits', [DepositController::class, 'index'])
        ->name('deposits.index');
    
    // Optional: Route for viewing single deposit
    Route::get('/deposits/{deposit}', [DepositController::class, 'show'])
        ->name('deposits.show');
});
