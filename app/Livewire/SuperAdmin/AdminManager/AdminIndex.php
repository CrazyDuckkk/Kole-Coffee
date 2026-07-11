<?php

namespace App\Livewire\SuperAdmin\AdminManager;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Manajemen User')]
class AdminIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $roleFilter = '';
    public string $statusFilter = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedRoleFilter(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->roleFilter = '';
        $this->statusFilter = '';

        $this->resetPage();
    }

    public function toggleActive(int $id): void
    {
        $user = User::query()
            ->whereHas('roles', function (Builder $query) {
                $query->whereIn('name', ['admin', 'super_admin']);
            })
            ->findOrFail($id);

        if ($user->id === Auth::id()) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Kamu tidak bisa menonaktifkan akun sendiri.',
            ]);

            return;
        }

        $user->update([
            'is_active' => ! $user->is_active,
        ]);

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => $user->is_active
                ? 'User berhasil diaktifkan.'
                : 'User berhasil dinonaktifkan.',
        ]);
    }

    public function render()
    {
        $users = User::query()
            ->with('roles')
            ->whereHas('roles', function (Builder $query) {
                $query->whereIn('name', ['admin', 'super_admin']);
            })
            ->when($this->search !== '', function (Builder $query) {
                $query->where(function (Builder $subQuery) {
                    $subQuery
                        ->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->roleFilter !== '', function (Builder $query) {
                $query->whereHas('roles', function (Builder $roleQuery) {
                    $roleQuery->where('name', $this->roleFilter);
                });
            })
            ->when($this->statusFilter === 'active', function (Builder $query) {
                $query->where('is_active', true);
            })
            ->when($this->statusFilter === 'inactive', function (Builder $query) {
                $query->where('is_active', false);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.super-admin.admin-manager.admin-index', [
            'users' => $users,
        ]);
    }
}