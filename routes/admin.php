<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\Auth\AdminLoginController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CommentController;



Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/login', [AdminLoginController::class, 'login'])->name('admin.login.submit');


Route::middleware(['admin'])
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        // Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        // Route::get('/orders/export', [OrderController::class, 'export'])->name('orders.export');
        // Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        // Route::get('/orders/{order}/pdf', [OrderController::class, 'exportPdf'])->name('orders.pdf'); 
        Route::get('users/datatable', [UserController::class, 'datatable'])->name('users.datatable');
        Route::get('posts/datatable', [PostController::class, 'datatable'])->name('posts.datatable');   

        Route::resource('posts', PostController::class);
        Route::resource('users', UserController::class)->only([
            'index', 'create', 'store', 'edit', 'update', 'destroy'
        ]);
        Route::get('users/export', [UserController::class, 'export'])->name('users.export');

        
        Route::resource('posts.comments', CommentController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
        ->names('posts.comments');
        
        Route::get('posts/{post}/comments/datatable', [CommentController::class, 'datatable'])->name('posts.comments.datatable');

    });
