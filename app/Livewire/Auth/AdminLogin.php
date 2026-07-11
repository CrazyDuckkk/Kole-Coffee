<?php

namespace App\Livewire\Auth;

use App\Models\User;
use App\Support\AuditLogger;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

#[Layout('layouts.auth')]
class AdminLogin extends Component
{
    #[Rule('required|email')]
    public string $email = '';

    #[Rule('required|min:6')]
    public string $password = '';

    public bool $remember = false;
    public string $errorMessage = '';

    public function login(): void
    {
        $this->validate();

        $key = 'login.' . Str::lower($this->email) . '.' . request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            $this->errorMessage = "Terlalu banyak percobaan. Coba lagi dalam {$seconds} detik.";
            return;
        }

        $credentials = [
            'email'     => $this->email,
            'password'  => $this->password,
            'is_active' => true,
        ];

        if (Auth::attempt($credentials, $this->remember)) {
            RateLimiter::clear($key);

            /** @var User $user */
            $user = Auth::user();

            // Sekarang Intelephense tahu $user adalah instance User
            $user->update(['last_login_at' => now()]);

AuditLogger::record(
    action: 'login',
    module: 'auth',
    description: 'User login ke admin panel.',
    newValues: [
        'user_id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
    ],
    userId: $user->id,
);

session()->regenerate();

            if ($user->isSuperAdmin()) {
                $this->redirect(route('superadmin.users.index'), navigate: true);
            } else {
                $this->redirect(route('admin.dashboard'), navigate: true);
            }

            return;
        }

        RateLimiter::hit($key);
        $this->errorMessage = 'Email atau password salah.';
        $this->reset('password');
    }

    public function render()
    {
        return view('livewire.auth.admin-login');
    }
}