@extends('layouts.public')

@section('title', 'Masuk ke Sistem')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left: Clean Login Card -->
            <div class="lg:col-span-6 surface-card p-7 sm:p-8">
                <h1 class="text-3xl font-extrabold tracking-tight">Masuk ke Akun</h1>
                <p class="text-[15.5px] text-muted mt-2">Gunakan akun pelanggan untuk memesan booth, atau akun staf untuk membuka papan kasir dan manajemen RBAC.</p>

                @if($errors->any())
                    <div role="alert" class="mt-5 px-4 py-3 rounded-[10px] stamp-maint text-sm font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.submit') }}" method="POST" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="block text-xs font-semibold mb-1.5">Alamat Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                            placeholder="nama@email.com" class="w-full px-3.5 py-2.5 input-ledger text-sm min-h-[44px]">
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold mb-1.5">Kata Sandi</label>
                        <input type="password" id="password" name="password" required autocomplete="current-password"
                            placeholder="Masukkan kata sandi"
                            class="w-full px-3.5 py-2.5 input-ledger text-sm min-h-[44px]">
                    </div>

                    <div class="flex items-center justify-between text-xs pt-1">
                        <label class="inline-flex items-center gap-2 text-muted">
                            <input type="checkbox" name="remember">
                            <span>Ingat sesi saya</span>
                        </label>
                        <a href="{{ route('register') }}" class="font-semibold hover:underline" style="color: var(--accent);">Daftar akun pelanggan</a>
                    </div>

                    <button type="submit" class="w-full btn-primary min-h-[46px] mt-2">
                        Masuk ke Sistem
                    </button>
                </form>
            </div>

            <!-- Right: Quick Demo Login Panel for 4 RBAC Roles -->
            <div class="lg:col-span-6 surface-card p-7 sm:p-8 space-y-5" data-ryux-ignore>
                <div class="border-b ledger-border pb-4">
                    <h2 class="text-xl font-bold tracking-tight">Masuk Cepat Demo (4 Role RBAC)</h2>
                    <p class="text-[14.5px] text-muted mt-1.5">Klik salah satu role di bawah untuk langsung menguji hak akses menu dan fitur CRUD. Kata sandi manual semua akun: <code>password</code>.</p>
                </div>

                <div class="space-y-3">
                    @php
                        $demoRoles = [
                            ['slug' => 'super_admin', 'title' => 'Super Admin / Owner', 'email' => 'admin@rentalps.test', 'desc' => 'Akses penuh ke 6 modul CRUD, matriks permission RBAC, dan laporan kas.'],
                            ['slug' => 'kasir', 'title' => 'Kasir / Operator', 'email' => 'kasir@rentalps.test', 'desc' => 'Papan timer booth, billing di tempat, pesanan F&B, dan verifikasi booking.'],
                            ['slug' => 'teknisi', 'title' => 'Teknisi / Inventaris', 'email' => 'teknisi@rentalps.test', 'desc' => 'Kelola unit PS, status perawatan maintenance, katalog game, dan stok F&B.'],
                            ['slug' => 'pelanggan', 'title' => 'Pelanggan / Member', 'email' => 'pelanggan@rentalps.test', 'desc' => 'Booking booth main di tempat, sewa PS bawa pulang, dan tiket pesanan saya.'],
                        ];
                    @endphp

                    @foreach($demoRoles as $dr)
                        <form action="{{ route('login.demo', $dr['slug']) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="w-full text-left p-4 rounded-[10px] border transition-colors hover:bg-[var(--bg-subtle)] btn-press"
                                style="border-color: var(--border-base); background-color: var(--bg-surface);">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[16px] font-bold" style="color: var(--text-primary);">{{ $dr['title'] }}</span>
                                    <span class="text-[14px] font-semibold" style="color: var(--accent);">Masuk 1-Klik</span>
                                </div>
                                <p class="text-[14px] text-muted mt-1 leading-relaxed">{{ $dr['desc'] }}</p>
                                <p class="text-[13px] font-mono-num text-muted mt-1.5">{{ $dr['email'] }}</p>
                            </button>
                        </form>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
