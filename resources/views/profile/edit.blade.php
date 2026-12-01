<x-layouts.app title="Profile & Ganti Password">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Profile Akun
        </h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Info Ringkas Akun --}}
        <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200">
            <div class="card-body p-6">
                <div class="flex items-center gap-4 mb-5 pb-4 border-b border-slate-100">
                    <div class="w-12 h-12 rounded-full bg-primary text-white flex items-center justify-center font-bold text-lg">
                        {{ strtoupper(substr($user->nama ?? 'U', 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-800 text-base">{{ $user->nama }}</h3>
                        <span class="inline-block mt-1 px-2.5 py-0.5 text-xs font-semibold uppercase rounded-md bg-indigo-100 text-indigo-700">
                            {{ $user->role }}
                        </span>
                    </div>
                </div>

                <div class="space-y-3 text-sm">
                    <div>
                        <p class="text-slate-400 text-xs uppercase font-semibold">Nama</p>
                        <p class="text-slate-800 font-medium">{{ $user->nama }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 text-xs uppercase font-semibold">Email</p>
                        <p class="text-slate-800 font-medium">{{ $user->email }}</p>
                    </div>
                    <div>
                        <p class="text-slate-400 text-xs uppercase font-semibold">Role</p>
                        <p class="text-slate-800 font-medium capitalize">{{ $user->role }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Ganti Password --}}
        <div class="lg:col-span-2 card bg-base-100 shadow-md rounded-2xl border border-slate-200">
            <div class="card-body p-8">
                <h3 class="text-lg font-bold text-slate-800 mb-6">
                    Ganti Password
                </h3>

                <form action="{{ route('profile.password.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="space-y-5 mb-8">

                        {{-- Password Lama --}}
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">
                                Password Lama <span class="text-red-500">*</span>
                            </label>
                            <input type="password" name="current_password"
                                placeholder="Masukkan password lama..."
                                class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none @error('current_password') border-red-500 @enderror"
                                required>
                            @error('current_password')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Password Baru --}}
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">
                                Password Baru <span class="text-red-500">*</span>
                            </label>
                            <input type="password" name="password"
                                placeholder="Minimal 8 karakter..."
                                class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none @error('password') border-red-500 @enderror"
                                required>
                            @error('password')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Konfirmasi Password Baru --}}
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1">
                                Konfirmasi Password Baru <span class="text-red-500">*</span>
                            </label>
                            <input type="password" name="password_confirmation"
                                placeholder="Ulangi password baru..."
                                class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none @error('password_confirmation') border-red-500 @enderror"
                                required>
                            @error('password_confirmation')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            class="px-6 py-2.5 rounded-xl bg-primary hover:bg-primary/90 text-white font-semibold text-sm transition">
                            <i class="fas fa-key mr-1"></i>
                            Simpan Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

</x-layouts.app>
