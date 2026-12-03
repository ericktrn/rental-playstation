@extends('layouts.public')

@section('title', 'Daftar Akun Pelanggan')

@section('content')
<div class="max-w-xl mx-auto px-4 py-10">
    <div class="surface-card rounded-[10px] p-6 sm:p-8">
        <h1 class="text-2xl font-extrabold tracking-tight">Daftar Akun Pelanggan</h1>
        <p class="text-sm text-muted mt-1">Buat akun member untuk memesan booth main di tempat atau menyewa konsol PS4/PS5 dibawa pulang.</p>

        @if($errors->any())
            <div role="alert" class="mt-4 p-3.5 rounded-[6px] stamp-maint text-sm">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.submit') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-xs font-bold mb-1.5">Nama Lengkap (Sesuai KTP/Identitas)</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autocomplete="name"
                    placeholder="Nama lengkap Anda"
                    class="w-full px-3.5 py-2.5 input-ledger text-sm min-h-[44px]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-bold mb-1.5">Alamat Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                        placeholder="email@domain.com"
                        class="w-full px-3.5 py-2.5 input-ledger text-sm min-h-[44px]">
                </div>
                <div>
                    <label for="phone" class="block text-xs font-bold mb-1.5">Nomor WhatsApp Aktif</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required inputmode="tel" autocomplete="tel"
                        placeholder="081234567890"
                        class="w-full px-3.5 py-2.5 input-ledger text-sm font-mono-num min-h-[44px]">
                </div>
            </div>

            <div>
                <label for="identity_number" class="block text-xs font-bold mb-1.5">NIK KTP (16 Digit, diperlukan saat sewa bawa pulang)</label>
                <input type="text" id="identity_number" name="identity_number" value="{{ old('identity_number') }}" inputmode="numeric"
                    placeholder="16 digit NIK KTP"
                    class="w-full px-3.5 py-2.5 input-ledger text-sm font-mono-num min-h-[44px]">
            </div>

            <div>
                <label for="address" class="block text-xs font-bold mb-1.5">Alamat Tempat Tinggal</label>
                <textarea id="address" name="address" rows="2"
                    placeholder="Jalan, RT/RW, Kelurahan, Kecamatan"
                    class="w-full px-3.5 py-2.5 input-ledger text-sm">{{ old('address') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-bold mb-1.5">Kata Sandi</label>
                    <input type="password" id="password" name="password" required autocomplete="new-password"
                        placeholder="Minimal 6 karakter"
                        class="w-full px-3.5 py-2.5 input-ledger text-sm min-h-[44px]">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold mb-1.5">Ulangi Kata Sandi</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"
                        placeholder="Ketik ulang kata sandi"
                        class="w-full px-3.5 py-2.5 input-ledger text-sm min-h-[44px]">
                </div>
            </div>

            <button type="submit" class="w-full py-3 px-4 rounded-[6px] btn-primary font-bold text-sm min-h-[48px]">
                Simpan & Masuk Sebagai Pelanggan
            </button>
        </form>
    </div>
</div>
@endsection
