<?php

namespace App\Livewire\Admin;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;

class AdminAccount extends Component
{
    public string $name = '';

    public string $email = '';

    public string $currentPassword = '';

    public string $newPassword = '';

    public string $newPassword_confirmation = '';

    public function mount(): void
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        $this->name = (string) $user->name;
        $this->email = (string) $user->email;
    }

    public function saveAccount(): void
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        $rules = [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'currentPassword' => ['required', 'current_password'],
            'newPassword' => ['nullable', 'string', 'confirmed', Password::min(10)->letters()->numbers()],
        ];

        $validated = $this->validate($rules, [
            'name.required' => 'Nama admin wajib diisi.',
            'email.required' => 'Email login wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah digunakan akun lain.',
            'currentPassword.required' => 'Masukkan password saat ini untuk menyimpan perubahan.',
            'currentPassword.current_password' => 'Password saat ini tidak sesuai.',
            'newPassword.confirmed' => 'Ulangi password baru tidak cocok.',
            'newPassword.min' => 'Password baru minimal 10 karakter dan harus kombinasi huruf & angka.',
        ]);

        $newEmail = strtolower(trim($validated['email']));
        $emailChanged = $newEmail !== strtolower((string) $user->email);
        $passwordChanged = filled($validated['newPassword'] ?? null);

        $updateData = [
            'name' => trim($validated['name']),
            'email' => $newEmail,
        ];

        if ($passwordChanged) {
            $updateData['password'] = Hash::make((string) $validated['newPassword']);
        }

        $user->update($updateData);

        $this->reset(['currentPassword', 'newPassword', 'newPassword_confirmation']);
        session()->regenerate();

        if ($passwordChanged || $emailChanged) {
            $this->invalidateOtherSessions($user->id);
        }

        $message = $passwordChanged
            ? 'Akun dan password baru berhasil disimpan. Semua sesi perangkat lain telah dikeluarkan.'
            : 'Profil dan email login admin berhasil disimpan.';

        session()->flash('account_message', $message);
    }

    public function logoutOtherSessions(): void
    {
        $user = Auth::user();
        if (! $user) {
            abort(403);
        }

        $this->invalidateOtherSessions($user->id);
        session()->flash('account_message', 'Semua sesi login di perangkat lain berhasil dikeluarkan.');
    }

    private function invalidateOtherSessions(int $userId): void
    {
        if (config('session.driver') === 'database' && Schema::hasTable('sessions')) {
            DB::table('sessions')
                ->where('user_id', $userId)
                ->where('id', '!=', session()->getId())
                ->delete();
        }
    }

    public function render()
    {
        return view('livewire.admin.admin-account')->layout('components.layouts.admin', ['title' => 'Akun & Password Admin']);
    }
}
