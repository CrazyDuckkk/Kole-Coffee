<?php

namespace App\Livewire\Admin\AuditTrail;

use App\Models\AuditTrail;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Audit Trail')]
class AuditIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $userFilter = '';
    public string $moduleFilter = '';
    public string $actionFilter = '';
    public string $startDate = '';
    public string $endDate = '';

    public array $moduleOptions = [
        'auth' => 'Auth',
        'product' => 'Produk',
        'stock' => 'Stok',
        'blog' => 'Blog',
        'testimonial' => 'Testimoni',
        'report' => 'Laporan',
    ];

    public array $actionOptions = [
        'login' => 'Login',
        'logout' => 'Logout',
        'create' => 'Tambah',
        'update' => 'Edit',
        'delete' => 'Hapus',
        'stock_update' => 'Update Stok',
        'export' => 'Export',
    ];

    public function mount(): void
    {
        $this->userFilter = (string) Auth::id();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedUserFilter(): void
    {
        $this->resetPage();
    }

    public function updatedModuleFilter(): void
    {
        $this->resetPage();
    }

    public function updatedActionFilter(): void
    {
        $this->resetPage();
    }

    public function updatedStartDate(): void
    {
        $this->resetPage();
    }

    public function updatedEndDate(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->userFilter = (string) Auth::id();
        $this->moduleFilter = '';
        $this->actionFilter = '';
        $this->startDate = '';
        $this->endDate = '';

        $this->resetPage();
    }

    public function render()
    {
        $audits = AuditTrail::query()
            ->with('user')
            ->where('user_id', Auth::id())
            ->when($this->search !== '', function (Builder $query) {
                $query->where(function (Builder $subQuery) {
                    $subQuery
                        ->where('description', 'like', '%' . $this->search . '%')
                        ->orWhere('ip_address', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->moduleFilter !== '', function (Builder $query) {
                $query->where('module', $this->moduleFilter);
            })
            ->when($this->actionFilter !== '', function (Builder $query) {
                $query->where('action', $this->actionFilter);
            })
            ->when($this->startDate !== '', function (Builder $query) {
                $query->whereDate('created_at', '>=', $this->startDate);
            })
            ->when($this->endDate !== '', function (Builder $query) {
                $query->whereDate('created_at', '<=', $this->endDate);
            })
            ->latest('created_at')
            ->paginate(15);

        return view('livewire.admin.audit-trail.audit-index', [
            'audits' => $audits,
            'users' => User::query()
                ->whereKey(Auth::id())
                ->orderBy('name')
                ->get(),
            'moduleOptions' => $this->moduleOptions,
            'actionOptions' => $this->actionOptions,
            'canFilterUser' => false,
            'pageTitle' => 'Audit Trail Saya',
            'pageDescription' => 'Admin operasional hanya dapat melihat aktivitas yang dilakukan oleh akun sendiri.',
        ]);
    }
}