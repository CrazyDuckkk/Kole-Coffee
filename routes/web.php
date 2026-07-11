<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AdminAuthController;

// ── Public ──────────────────────────────────────────────────
Route::get('/',            App\Livewire\Public\HomePage::class)->name('home');
Route::get('/about',       App\Livewire\Public\AboutPage::class)->name('about');
Route::get('/contact',     App\Livewire\Public\ContactPage::class)->name('contact');
Route::get('/testimonials',App\Livewire\Public\TestimonialsPage::class)->name('testimonials');
Route::get('/products',    App\Livewire\Public\Product\ProductCatalog::class)->name('products.index');
Route::get('/products/{slug}', App\Livewire\Public\Product\ProductDetail::class)->name('products.show');
Route::get('/blog',        App\Livewire\Public\Blog\BlogList::class)->name('blog.index');
Route::get('/blog/{slug}', App\Livewire\Public\Blog\BlogDetail::class)->name('blog.show');

// ── Auth ─────────────────────────────────────────────────────
Route::get('/admin/login',  App\Livewire\Auth\AdminLogin::class)->name('admin.login');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');