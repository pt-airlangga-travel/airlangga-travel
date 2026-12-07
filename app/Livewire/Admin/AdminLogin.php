<?php

namespace App\Livewire\Admin;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Component;

class AdminLogin extends Component
{
    public string $email = '';

    public string $password = '';

    public string $errorMessage = '';

    public function login(): mixed
    {
        $this->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $ip = (string) request()->ip();
        $throttleKey = Str::transliterate(Str::lower(trim($this->email)).'|'.$ip);
        $ipThrottleKey = 'admin-login-ip:'.$ip;

        if (RateLimiter::tooManyAttempts($throttleKey, 5) || RateLimiter::tooManyAttempts($ipThrottleKey, 15)) {
            $seconds = max(
                RateLimiter::availableIn($throttleKey),
                RateLimiter::availableIn($ipThrottleKey)
            );
            $this->errorMessage = "Terlalu banyak percobaan login gagal. Silakan coba lagi dalam {$seconds} detik.";

            return null;
        }

        if (Auth::attempt(['email' => trim($this->email), 'password' => $this->password])) {
            RateLimiter::clear($throttleKey);
            RateLimiter::clear($ipThrottleKey);
            session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        RateLimiter::hit($throttleKey, 60);
        RateLimiter::hit($ipThrottleKey, 60);

        $this->password = '';
        $this->errorMessage = 'Email atau password salah. Silakan coba lagi.';

        return null;
    }

    public function render()
    {
        return view('livewire.admin.admin-login')->layout('components.layouts.app', ['title' => 'Admin Login | Airlangga Travel']);
    }
}
