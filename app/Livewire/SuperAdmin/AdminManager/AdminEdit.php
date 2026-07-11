<?php

namespace App\Livewire\SuperAdmin\AdminManager;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Spatie\Permission\Models\Role;

#[Layout('layouts.admin')]
#[Title('Edit Admin')]
class AdminEdit extends Component
{
    public int $userId;

    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $role = 'admin';
    public bool $is_active = true;

    public function mount(int $id): void
    {
        $user = User::query()
            ->with('roles')
            ->whereHas('roles', function ($query) {
                $query->whereIn('name', ['admin', 'super_admin']);
            })
            ->findOrFail($id);

        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->roles->first()?->name ?? 'admin';
        $this->is_active = (bool) $user->is_active;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($this->userId),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'super_admin'])],
            'is_active' => ['boolean'],
        ], [
            'name.required' => 'Nama admin wajib diisi.',
            'email.required' => 'Email admin wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'role.required' => 'Role wajib dipilih.',
        ]);

        $user = User::findOrFail($this->userId);

        if ($user->id === Auth::id() && ! $validated['is_active']) {
            $this->addError('is_active', 'Kamu tidak bisa menonaktifkan akun sendiri.');

            return;
        }

        if ($user->id === Auth::id() && $validated['role'] !== 'super_admin') {
            $this->addError('role', 'Kamu tidak bisa menurunkan role akun sendiri dari super admin.');

            return;
        }

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'is_active' => $validated['is_active'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        $user->syncRoles([$validated['role']]);

        $this->redirect(route('superadmin.users.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.super-admin.admin-manager.admin-edit', [
            'title' => 'Edit Admin',
            'description' => 'Ubah data admin, status akun, role, atau reset password.',
            'submitLabel' => 'Update Admin',
            'isEdit' => true,
        ]);
    }
}