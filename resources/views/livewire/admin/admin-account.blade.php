<div class="max-w-3xl mx-auto space-y-6">

    <div class="bg-slate-950 p-6 rounded-2xl border border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-black text-white tracking-tight">Akun &amp; Password Admin</h2>
            <p class="text-xs text-slate-400 mt-1">
                Ubah nama, email login, atau password baru dalam satu form.
            </p>
        </div>
        <button type="button"
                wire:click="logoutOtherSessions"
                wire:confirm="Keluarkan seluruh sesi login admin di perangkat atau browser lain?"
                class="px-4 py-2.5 rounded-xl bg-amber-500/15 hover:bg-amber-500/25 text-amber-300 border border-amber-500/30 text-xs font-bold transition-colors shrink-0">
            🔒 Keluarkan Perangkat Lain
        </button>
    </div>

    <form wire:submit.prevent="saveAccount" class="bg-slate-950 rounded-3xl p-6 sm:p-8 border border-slate-800 space-y-5 text-xs shadow-xl">

        @if(session()->has('account_message'))
            <div class="p-4 rounded-2xl bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 text-xs font-bold">
                {{ session('account_message') }}
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-bold text-slate-300 mb-1.5">Nama Admin</label>
                <input type="text"
                       wire:model="name"
                       required
                       class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
                @error('name') <span class="text-rose-400 mt-1 block font-bold">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block font-bold text-slate-300 mb-1.5">Email Login (Username)</label>
                <input type="email"
                       wire:model="email"
                       required
                       class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
                @error('email') <span class="text-rose-400 mt-1 block font-bold">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="pt-4 border-t border-slate-800 space-y-4">
            <div>
                <label class="block font-bold text-slate-300 mb-1.5">
                    Password Baru <span class="font-normal text-slate-500">(Opsional — kosongkan jika tidak ingin ganti password)</span>
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <input type="password"
                               wire:model="newPassword"
                               autocomplete="new-password"
                               placeholder="Minimal 10 karakter (huruf & angka)"
                               class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        @error('newPassword') <span class="text-rose-400 mt-1 block font-bold">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <input type="password"
                               wire:model="newPassword_confirmation"
                               autocomplete="new-password"
                               placeholder="Ulangi password baru"
                               class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
                    </div>
                </div>
            </div>

            <div>
                <label class="block font-bold text-amber-300 mb-1.5">Password Saat Ini (Wajib untuk konfirmasi)</label>
                <input type="password"
                       wire:model="currentPassword"
                       required
                       autocomplete="current-password"
                       placeholder="Masukkan password Anda yang sekarang"
                       class="w-full px-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-white focus:ring-2 focus:ring-sky-500 focus:outline-none">
                @error('currentPassword') <span class="text-rose-400 mt-1 block font-bold">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="pt-2 flex justify-end border-t border-slate-800">
            <button type="submit"
                    wire:loading.attr="disabled"
                    class="w-full sm:w-auto px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold shadow-lg shadow-emerald-600/20 transition-all disabled:opacity-50">
                <span wire:loading.remove wire:target="saveAccount">💾 Simpan Perubahan</span>
                <span wire:loading wire:target="saveAccount">Menyimpan...</span>
            </button>
        </div>
    </form>

</div>
