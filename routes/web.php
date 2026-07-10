<?php

use App\Http\Controllers\ProfileController;
use App\Livewire\CategoryComponent;
use App\Livewire\AddProductComponent;
use App\Livewire\OrderManagementComponent;
use App\Livewire\BrowseProductsComponent;
use App\Livewire\SingleProductComponent;
use App\Livewire\CartComponent;
use App\Http\Controllers\CategoryController;

use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'rolemanager:customer'])->name('dashboard');

// Vendor dashboard route (for users with vendor role)
Route::get('/vendor', function () {
    return view('vendor');
})->middleware(['auth', 'verified', 'rolemanager:vendor'])->name('vendor');

Route::get('/admin/dashboard', function () {
    return view('admin');
})->middleware(['auth', 'verified', 'rolemanager:admin'])->name('admin');

Route::middleware(['auth', 'verified', 'rolemanager:admin'])->group(function () {

    Route::get('/admin/categories', CategoryComponent::class)->name('admin.categories');

    Route::get('/admin/add-product', AddProductComponent::class)->name('admin.add-product');

    Route::get('/admin/orders', OrderManagementComponent::class)->name('admin.orders');

});

Route::get('/', BrowseProductsComponent::class)->name('products.browse');

Route::get('/product/{product}', SingleProductComponent::class)->name('product.show');

Route::get('/category/{category}', [CategoryController::class, 'index'])->name('category.show');

Route::middleware(['auth', 'verified', 'rolemanager:customer'])->group(function(){

    Route::get('/cart', CartComponent::class)->name('cart');

});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';