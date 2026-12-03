@extends('layouts.public')

@section('title', 'Formulir Booking Booth & Sewa PS Bawa Pulang')

@section('content')
@php
    $unitsJson = $units->mapWithKeys(fn($u) => [
        $u->id => [
            'name' => $u->name,
            'code' => $u->code,
            'hourly_rate' => $u->hourly_rate,
            'daily_rate' => $u->daily_rate,
            'service_mode' => $u->service_mode,
        ]
    ]);
@endphp

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
     x-data="{
        units: {{ Js::from($unitsJson) }},
        unitId: {{ $selectedUnitId }},
        rentalType: '{{ $selectedMode }}',
        durationHours: 2,
        durationDays: 1,
        extraControllers: 0,
        paymentMethod: 'qris',
        currentUnit() {
            return this.units[this.unitId] || { name: '-', hourly_rate: 15000, daily_rate: 150000 };
        },
        baseCost() {
            const u = this.currentUnit();
            return this.rentalType === 'take_home'
                ? this.durationDays * u.daily_rate
                : this.durationHours * u.hourly_rate;
        },
        extraStikCost() {
            return this.rentalType === 'take_home'
                ? this.extraControllers * 15000 * this.durationDays
                : this.extraControllers * 5000;
        },
        totalCost() {
            return this.baseCost() + this.extraStikCost();
        },
        formatRp(val) {
            return 'Rp' + Number(val || 0).toLocaleString('id-ID');
        },
        paymentLabel() {
            const labels = { qris: 'QRIS Toko', transfer: 'Transfer Bank', cash: 'Tunai di Kasir' };
            return labels[this.paymentMethod] || 'QRIS Toko';
        }
     }">

    <div class="mb-6 border-b ledger-border pb-4">
        <a href="{{ route('portal.index') }}" class="text-xs font-mono-num font-semibold text-muted hover:underline">Kembali ke Papan Ketersediaan</a>
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight mt-1">Tiket Pemesanan Booth & Sewa Bawa Pulang</h1>
        <p class="text-sm text-muted mt-0.5">Pilih jenis layanan, unit konsol, dan waktu sewa. Rincian biaya tampil di tiket ringkasan kanan.</p>
    </div>

    @guest
        <div class="mb-6 p-4 rounded-[8px] stamp-booked flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-sm font-bold">Masuk ke akun pelanggan sebelum mengirim tiket pesanan</p>
                <p class="text-xs mt-0.5">Gunakan tombol simulasi 1-Klik (Role: Pelanggan) di halaman login untuk langsung mencoba alur pemesanan.</p>
            </div>
            <a href="{{ route('login') }}" class="px-4 py-2.5 rounded-[6px] btn-primary text-xs font-bold whitespace-nowrap min-h-[44px] inline-flex items-center">
                Masuk / Demo Pelanggan
            </a>
        </div>
    @endguest

    <form action="{{ route('portal.booking.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        @csrf

        <!-- Left Form Inputs -->
        <div class="lg:col-span-7 surface-card rounded-[10px] p-6 space-y-6">
            <!-- Step 1: Mode Layanan -->
            <fieldset>
                <legend class="block text-xs font-mono-num font-bold uppercase tracking-wider text-muted mb-2.5">1. Pilih Jenis Layanan</legend>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="p-3.5 rounded-[8px] border flex items-start gap-3"
                           :class="rentalType === 'online_booking_onsite' ? 'surface-subtle border-2' : 'surface-card ledger-border'">
                        <input type="radio" name="rental_type" value="online_booking_onsite" x-model="rentalType" class="mt-1">
                        <span>
                            <span class="text-sm font-bold block">Booking Main di Tempat</span>
                            <span class="text-xs text-muted">Kunci jadwal booth per jam</span>
                        </span>
                    </label>
                    <label class="p-3.5 rounded-[8px] border flex items-start gap-3"
                           :class="rentalType === 'take_home' ? 'surface-subtle border-2' : 'surface-card ledger-border'">
                        <input type="radio" name="rental_type" value="take_home" x-model="rentalType" class="mt-1">
                        <span>
                            <span class="text-sm font-bold block">Sewa Bawa Pulang</span>
                            <span class="text-xs text-muted">Sewa konsol harian (Wajib KTP/SIM)</span>
                        </span>
                    </label>
                </div>
            </fieldset>

            <!-- Step 2: Unit & Waktu -->
            <div class="space-y-4 pt-3 border-t ledger-border">
                <div>
                    <label for="bk_unit" class="block text-xs font-bold mb-1.5">2. Pilih Unit / Booth PlayStation</label>
                    <select id="bk_unit" name="playstation_unit_id" x-model.number="unitId" required
                        class="w-full px-3.5 py-2.5 input-ledger text-sm font-medium min-h-[44px]">
                        @foreach($units as $u)
                            <option value="{{ $u->id }}">
                                [{{ $u->code }}] {{ $u->name }} ({{ $u->console_type }}) : Rp{{ number_format($u->hourly_rate, 0, ',', '.') }}/jam · Rp{{ number_format($u->daily_rate, 0, ',', '.') }}/hari
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="bk_start" class="block text-xs font-bold mb-1.5">Waktu Mulai</label>
                        <input type="datetime-local" id="bk_start" name="start_time" value="{{ now()->addHour()->format('Y-m-d\TH:00') }}" required
                            class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num min-h-[44px]">
                    </div>

                    <div x-show="rentalType === 'online_booking_onsite'">
                        <label for="bk_hours" class="block text-xs font-bold mb-1.5">Durasi Main (Jam)</label>
                        <input type="number" id="bk_hours" name="duration_hours" x-model.number="durationHours" min="1" max="12"
                            class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num min-h-[44px]">
                    </div>

                    <div x-show="rentalType === 'take_home'">
                        <label for="bk_days" class="block text-xs font-bold mb-1.5">Durasi Sewa (Hari)</label>
                        <input type="number" id="bk_days" name="duration_days" x-model.number="durationDays" min="1" max="14"
                            class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num min-h-[44px]">
                    </div>
                </div>

                <div>
                    <label for="bk_extra" class="block text-xs font-bold mb-1.5">
                        Tambahan Stik (<span x-text="rentalType === 'take_home' ? '+Rp15.000/hari per stik' : '+Rp5.000 per stik'"></span>)
                    </label>
                    <input type="number" id="bk_extra" name="extra_controllers" x-model.number="extraControllers" min="0" max="4"
                        class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num min-h-[44px]">
                </div>
            </div>

            <!-- Step 3: Data Penyewa & Jaminan -->
            <div class="space-y-4 pt-3 border-t ledger-border">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="bk_name" class="block text-xs font-bold mb-1">Nama Penyewa</label>
                        <input type="text" id="bk_name" name="customer_name" value="{{ auth()->user()?->name }}" required
                            placeholder="Nama sesuai KTP/Identitas"
                            class="w-full px-3.5 py-2 input-ledger text-sm min-h-[44px]">
                    </div>
                    <div>
                        <label for="bk_phone" class="block text-xs font-bold mb-1">Nomor WhatsApp</label>
                        <input type="tel" id="bk_phone" name="customer_phone" value="{{ auth()->user()?->phone }}" required inputmode="tel"
                            placeholder="081234567890"
                            class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num min-h-[44px]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4" x-show="rentalType === 'take_home'">
                    <div>
                        <label for="bk_nik" class="block text-xs font-bold mb-1">NIK KTP (16 Digit)</label>
                        <input type="text" id="bk_nik" name="customer_nik" value="{{ auth()->user()?->identity_number }}" inputmode="numeric"
                            placeholder="3273..."
                            class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num min-h-[44px]">
                    </div>
                    <div>
                        <label for="bk_col" class="block text-xs font-bold mb-1">Jaminan Identitas Asli</label>
                        <select id="bk_col" name="collateral_type" class="w-full px-3.5 py-2 input-ledger text-sm min-h-[44px]">
                            <option value="KTP">KTP Asli</option>
                            <option value="SIM">SIM A/C Asli</option>
                            <option value="Kartu Pelajar">Kartu Mahasiswa / Pelajar</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="bk_notes" class="block text-xs font-bold mb-1">Catatan Permintaan Game</label>
                    <input type="text" id="bk_notes" name="notes" placeholder="Contoh: Siapkan EA Sports FC 25 & Tekken 8"
                        class="w-full px-3.5 py-2 input-ledger text-sm min-h-[44px]">
                </div>
            </div>
        </div>

        <!-- Right Ticket Summary & Payment Column (RX-UX-15 & RX-IX-17) -->
        <div class="lg:col-span-5 surface-card rounded-[10px] p-6 space-y-5 sticky top-24">
            <div class="border-b ledger-border pb-3">
                <p class="text-xs font-mono-num font-bold text-muted">TIKET RINGKASAN BIAYA</p>
                <h2 class="text-lg font-extrabold mt-0.5">Metode Bayar & Total</h2>
            </div>

            <fieldset>
                <legend class="text-xs font-bold mb-2">Pilih Metode Pembayaran</legend>
                <div class="space-y-2">
                    <label class="p-3 rounded-[6px] border flex items-center justify-between"
                           :class="paymentMethod === 'qris' ? 'surface-subtle font-bold' : 'surface-card ledger-border'">
                        <span class="flex items-center gap-2.5">
                            <input type="radio" name="payment_method" value="qris" x-model="paymentMethod">
                            <span class="text-xs">QRIS Toko</span>
                        </span>
                        <span class="text-xs font-mono-num">Biaya Rp0</span>
                    </label>
                    <label class="p-3 rounded-[6px] border flex items-center justify-between"
                           :class="paymentMethod === 'transfer' ? 'surface-subtle font-bold' : 'surface-card ledger-border'">
                        <span class="flex items-center gap-2.5">
                            <input type="radio" name="payment_method" value="transfer" x-model="paymentMethod">
                            <span class="text-xs">Transfer Bank BCA / Mandiri</span>
                        </span>
                        <span class="text-xs font-mono-num text-muted">Dicek Kasir</span>
                    </label>
                    <label class="p-3 rounded-[6px] border flex items-center justify-between"
                           :class="paymentMethod === 'cash' ? 'surface-subtle font-bold' : 'surface-card ledger-border'">
                        <span class="flex items-center gap-2.5">
                            <input type="radio" name="payment_method" value="cash" x-model="paymentMethod">
                            <span class="text-xs">Tunai Saat Tiba di Kasir</span>
                        </span>
                        <span class="text-xs font-mono-num text-muted">Bayar di Tempat</span>
                    </label>
                </div>
            </fieldset>

            <div class="p-4 rounded-[8px] surface-subtle space-y-2.5 text-xs">
                <div class="flex justify-between">
                    <span class="text-muted">Unit Dipilih</span>
                    <span class="font-bold" x-text="currentUnit().name"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-muted">Sewa Unit</span>
                    <span class="font-mono-num font-semibold" x-text="formatRp(baseCost())"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-muted">Tambahan Stik (<span x-text="extraControllers"></span>x)</span>
                    <span class="font-mono-num font-semibold" x-text="formatRp(extraStikCost())"></span>
                </div>
                <div class="flex justify-between pt-2.5 ticket-divider text-sm font-extrabold">
                    <span>Total (<span x-text="paymentLabel()"></span>)</span>
                    <span class="font-mono-num" x-text="formatRp(totalCost())"></span>
                </div>
            </div>

            @auth
                <button type="submit" class="w-full py-3.5 px-4 rounded-[6px] btn-primary font-bold text-sm min-h-[48px]">
                    Kirim Tiket Pesanan · <span class="font-mono-num" x-text="formatRp(totalCost())"></span>
                </button>
            @else
                <a href="{{ route('login') }}" class="w-full py-3.5 px-4 rounded-[6px] btn-primary font-bold text-sm min-h-[48px] inline-flex items-center justify-center">
                    Masuk untuk Mengirim Pesanan
                </a>
            @endauth
        </div>
    </form>
</div>
@endsection
