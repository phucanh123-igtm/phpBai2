<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/hello', function () {
    return "Hello Laravel";
});

Route::redirect('/', '/products');
Route::resource('products', ProductController::class);

