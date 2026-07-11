<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['admin'])->group(function () {

    Route::get('/admin/dashboard',
        App\Livewire\Admin\Dashboard::class)->name('admin.dashboard');

    // Products
    Route::get('/admin/products',
        App\Livewire\Admin\Product\ProductIndex::class)->name('admin.products.index');
    Route::get('/admin/products/create',
        App\Livewire\Admin\Product\ProductCreate::class)->name('admin.products.create');
    Route::get('/admin/products/{id}/edit',
        App\Livewire\Admin\Product\ProductEdit::class)->name('admin.products.edit');
    Route::get('/admin/products/{id}/images',
        App\Livewire\Admin\Product\ProductImages::class)->name('admin.products.images');

   // Master Data
Route::get('/admin/master/product-forms',
    App\Livewire\Admin\MasterData\ProductFormIndex::class)->name('admin.master.product-forms');
Route::get('/admin/master/species',
    App\Livewire\Admin\MasterData\SpeciesIndex::class)->name('admin.master.species');
Route::get('/admin/master/origins',
    App\Livewire\Admin\MasterData\OriginIndex::class)->name('admin.master.origins');
Route::get('/admin/master/processes',
    App\Livewire\Admin\MasterData\ProcessIndex::class)->name('admin.master.processes');
Route::get('/admin/master/roast-levels',
    App\Livewire\Admin\MasterData\RoastLevelIndex::class)->name('admin.master.roast-levels');

    // Blog
    Route::get('/admin/blog',
        App\Livewire\Admin\Blog\BlogIndex::class)->name('admin.blog.index');
    Route::get('/admin/blog/create',
        App\Livewire\Admin\Blog\BlogCreate::class)->name('admin.blog.create');
    Route::get('/admin/blog/{id}/edit',
        App\Livewire\Admin\Blog\BlogEdit::class)->name('admin.blog.edit');

    // Testimonials
Route::get('/admin/testimonials',
    App\Livewire\Admin\Testimonial\TestimonialIndex::class)->name('admin.testimonials.index');

Route::get('/admin/testimonials/create',
    App\Livewire\Admin\Testimonial\TestimonialForm::class)->name('admin.testimonials.create');

Route::get('/admin/testimonials/{testimonialId}/edit',
    App\Livewire\Admin\Testimonial\TestimonialForm::class)->name('admin.testimonials.edit');

    // Stock
    Route::get('/admin/stocks',
        App\Livewire\Admin\Product\StockIndex::class)->name('admin.stocks.index');

    // Reports
    Route::get('/admin/reports',
        App\Livewire\Admin\Report\ReportIndex::class)->name('admin.reports.index');

    // Audit Trail
    Route::get('/admin/audit-trail',
        App\Livewire\Admin\AuditTrail\AuditIndex::class)->name('admin.audit-trail.index');

    // Settings
    Route::get('/admin/settings',
        App\Livewire\Admin\Settings\SettingsIndex::class)->name('admin.settings.index');

});