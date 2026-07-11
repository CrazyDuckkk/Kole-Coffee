<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['admin', 'super_admin'])->group(function () {

    Route::get('/admin/owner-dashboard',
        App\Livewire\SuperAdmin\Dashboard::class)->name('superadmin.dashboard');

    Route::get('/admin/users',
        App\Livewire\SuperAdmin\AdminManager\AdminIndex::class)->name('superadmin.users.index');

    Route::get('/admin/users/create',
        App\Livewire\SuperAdmin\AdminManager\AdminCreate::class)->name('superadmin.users.create');

    Route::get('/admin/users/{id}/edit',
        App\Livewire\SuperAdmin\AdminManager\AdminEdit::class)->name('superadmin.users.edit');

    Route::get('/admin/full-audit-trail',
        App\Livewire\SuperAdmin\AuditTrail\FullAuditIndex::class)->name('superadmin.full-audit-trail.index');

    Route::get('/admin/advanced-reports',
        App\Livewire\SuperAdmin\Report\AdvancedReport::class)->name('superadmin.advanced-reports.index');

});