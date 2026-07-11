<?php

namespace App\Livewire\SuperAdmin\AuditTrail;

use App\Models\AuditTrail;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Full Audit Trail')]
class FullAuditIndex extends Component
{
    use WithPagination;

    public string $search        = '';
    public string $userFilter    = '';
    public string $moduleFilter  = '';
    public string $actionFilter  = '';
    public string $startDate     = '';
    public string $endDate       = '';

    public array $moduleOptions = [
        'auth'        => 'Auth',
        'product'     => 'Produk',
        'stock'       => 'Stok',
        'blog'        => 'Blog',
        'testimonial' => 'Testimoni',
        'report'      => 'Laporan',
        'settings'    => 'Pengaturan',
        'user'        => 'Manajemen User',
    ];

    public array $actionOptions = [
        'login'        => 'Login',
        'logout'       => 'Logout',
        'create'       => 'Tambah',
        'update'       => 'Edit',
        'delete'       => 'Hapus',
        'stock_update' => 'Update Stok',
        'export'       => 'Export',
    ];

    // ── Reset pagination saat filter berubah ───────────────────────
    public function updatedSearch(): void        { $this->resetPage(); }
    public function updatedUserFilter(): void    { $this->resetPage(); }
    public function updatedModuleFilter(): void  { $this->resetPage(); }
    public function updatedActionFilter(): void  { $this->resetPage(); }
    public function updatedStartDate(): void     { $this->resetPage(); }
    public function updatedEndDate(): void       { $this->resetPage(); }

    public function resetFilters(): void
    {
        $this->search       = '';
        $this->userFilter   = '';
        $this->moduleFilter = '';
        $this->actionFilter = '';
        $this->startDate    = '';
        $this->endDate      = '';

        $this->resetPage();
    }

    // ── Summary stats untuk header cards ───────────────────────────
    private function getSummary(): array
    {
        $today = now()->toDateString();

        return [
            'total'        => AuditTrail::count(),
            'today'        => AuditTrail::whereDate('created_at', $today)->count(),
            'total_users'  => User::count(),
            'active_users' => User::where('is_active', true)->count(),
        ];
    }

    public function render()
    {
        // ── Query utama — TANPA filter user_id (super admin lihat semua) ──
        $audits = AuditTrail::query()
            ->with('user')
            ->when($this->search !== '', function (Builder $query) {
                $query->where(function (Builder $sub) {
                    $sub->where('description', 'like', '%' . $this->search . '%')
                        ->orWhere('ip_address', 'like', '%' . $this->search . '%')
                        ->orWhereHas('user', function (Builder $u) {
                            $u->where('name', 'like', '%' . $this->search . '%')
                              ->orWhere('email', 'like', '%' . $this->search . '%');
                        });
                });
            })
            ->when($this->userFilter !== '', function (Builder $query) {
                $query->where('user_id', $this->userFilter);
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
            ->paginate(20);

        return view('livewire.super-admin.audit-trail.full-audit-index', [
            'audits'          => $audits,
            'summary'         => $this->getSummary(),
            'users'           => User::orderBy('name')->get(),
            'moduleOptions'   => $this->moduleOptions,
            'actionOptions'   => $this->actionOptions,
            'canFilterUser'   => true,
            'pageTitle'       => 'Full Audit Trail',
            'pageDescription' => 'Super Admin dapat melihat seluruh aktivitas semua admin dan owner di sistem KOLE Coffee.',
        ]);
    }
}