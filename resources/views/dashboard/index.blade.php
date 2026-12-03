@extends('layouts.app')

@section('title', 'Papan Booth & Timer Kasir')
@section('header', 'Papan Monitor Booth & Billing Kasir')

@section('content')
<div class="space-y-7" x-data="{
    startModalUnit: null,
    startUnitName: '',
    startHourlyRate: 0,
    startDailyRate: 0,
    rentalType: 'onsite_package',
    durationHours: 2,
    durationDays: 1,
    extraControllers: 0,
    fnbModalRentalId: null,
    fnbModalInvoice: '',
    computedTotal() {
        if (this.rentalType === 'take_home') {
            return (this.durationDays * this.startDailyRate) + (this.extraControllers * 15000 * this.durationDays);
        }
        if (this.rentalType === 'onsite_open') {
            return this.startHourlyRate + (this.extraControllers * 5000);
        }
        return (this.durationHours * this.startHourlyRate) + (this.extraControllers * 5000);
    },
    formatRupiah(n) {
        return 'Rp' + Number(n || 0).toLocaleString('id-ID');
    }
}">
    <!-- Compact Operational Summary Bar (Flat surface, divided columns, real database counts only) -->
    <div class="surface-card grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-[var(--border-base)]">
        <div class="p-5">
            <p class="text-[14px] font-semibold text-muted">Booth Tersedia</p>
            <p class="text-3xl sm:text-[34px] font-extrabold font-mono-num tracking-tight mt-1">
                {{ $stats['units_available'] }}<span class="text-lg font-semibold text-muted">/{{ $stats['units_total'] }}</span>
            </p>
            <p class="text-[14px] text-muted mt-1">{{ $stats['units_in_use'] }} sedang main · {{ $stats['units_booked'] }} dibooking</p>
        </div>

        <div class="p-5">
            <p class="text-[14px] font-semibold text-muted">Antrean Verifikasi Kasir</p>
            <p class="text-3xl sm:text-[34px] font-extrabold font-mono-num tracking-tight mt-1">{{ $stats['pending_approvals'] }}</p>
            <a href="{{ route('rentals.index', ['status' => 'pending_approval']) }}" class="text-[14px] font-semibold mt-1 inline-block hover:underline" style="color: var(--accent);">
                Lihat antrean booking
            </a>
        </div>

        <div class="p-5">
            <p class="text-[14px] font-semibold text-muted">Sewa Bawa Pulang Aktif</p>
            <p class="text-3xl sm:text-[34px] font-extrabold font-mono-num tracking-tight mt-1">{{ $stats['active_take_home'] }}</p>
            <a href="{{ route('rentals.index', ['rental_type' => 'take_home']) }}" class="text-[14px] font-semibold mt-1 inline-block hover:underline" style="color: var(--accent);">
                Pantau pengembalian
            </a>
        </div>

        <div class="p-5">
            <p class="text-[14px] font-semibold text-muted">Kas Masuk Hari Ini</p>
            <p class="text-2xl sm:text-[30px] font-extrabold font-mono-num tracking-tight mt-1">
                Rp{{ number_format($stats['revenue_today'], 0, ',', '.') }}
            </p>
            <p class="text-[13.5px] text-muted mt-1 font-mono-num">Akumulasi: Rp{{ number_format($stats['revenue_total'], 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Live Booth Floor Grid (Theme-locked crisp surfaces, scannable semantic status panels) -->
    <div class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-lg font-bold tracking-tight">Status Lantai Booth & Unit</h2>
                <p class="text-xs text-muted">Timer berjalan otomatis setiap detik. Klik tombol aksi pada kartu untuk menambah F&B, perpanjang durasi, atau menyelesaikan sesi.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-[11px] font-semibold">
                <span class="px-2.5 py-1 stamp-available">Tersedia</span>
                <span class="px-2.5 py-1 stamp-busy">Sedang Main</span>
                <span class="px-2.5 py-1 stamp-booked">Dibooking</span>
                <span class="px-2.5 py-1 stamp-maint">Maintenance</span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            @foreach($units as $unit)
                @php
                    $activeRental = $unit->rentals->firstWhere('status', 'active')
                        ?? $unit->rentals->firstWhere('status', 'overdue')
                        ?? $unit->rentals->firstWhere('status', 'booked')
                        ?? $unit->rentals->firstWhere('status', 'pending_approval');
                    $isBookedState = $unit->status === 'booked';
                @endphp

                <article class="surface-card p-5 flex flex-col justify-between gap-4"
                         @if($activeRental && $unit->status === 'in_use')
                            style="border-color: var(--st-busy-bd);"
                         @elseif($activeRental && $isBookedState)
                            style="border-color: var(--st-book-bd);"
                         @endif>
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <code class="px-2.5 py-0.5 text-[13px] font-semibold rounded-[6px] surface-subtle text-muted">{{ $unit->code }}</code>
                                    <span class="text-[14px] text-muted truncate">{{ $unit->console_type }} · {{ $unit->room_category }}</span>
                                </div>
                                <h3 class="text-[19px] font-bold leading-snug mt-2">{{ $unit->name }}</h3>
                                <p class="text-[14px] text-muted mt-0.5">{{ $unit->tv_spec ?: 'Paket Konsol Lengkap' }} · {{ $unit->controllers_count }} Stik</p>
                            </div>

                            @if($unit->status === 'available')
                                <span class="px-3 py-1 text-[13px] font-semibold stamp-available flex-shrink-0">Tersedia</span>
                            @elseif($unit->status === 'in_use')
                                <span class="px-3 py-1 text-[13px] font-semibold stamp-busy flex-shrink-0">Sedang Main</span>
                            @elseif($unit->status === 'booked')
                                <span class="px-3 py-1 text-[13px] font-semibold stamp-booked flex-shrink-0">Dibooking</span>
                            @else
                                <span class="px-3 py-1 text-[13px] font-semibold stamp-maint flex-shrink-0">Maintenance</span>
                            @endif
                        </div>

                        <!-- Active Session Telemetry Panel (High-contrast tinted surface matching active theme) -->
                        @if($activeRental)
                            <div class="mt-4 p-4 rounded-[10px] space-y-2.5"
                                 style="{{ $isBookedState
                                    ? 'background-color: var(--st-book-bg); border: 1px solid var(--st-book-bd);'
                                    : 'background-color: var(--st-busy-bg); border: 1px solid var(--st-busy-bd);' }}"
                                 x-data="liveSessionTimer({
                                    startIso: '{{ $activeRental->start_time?->toIso8601String() }}',
                                    endIso: '{{ $activeRental->end_time?->toIso8601String() }}',
                                    isOpenBill: {{ $activeRental->rental_type === 'onsite_open' ? 'true' : 'false' }},
                                    hourlyRate: {{ $unit->hourly_rate }},
                                    fnbAmount: {{ $activeRental->fnb_amount }},
                                    baseTotal: {{ $activeRental->total_amount }}
                                 })"
                                 x-init="initTimer()">
                                <div class="flex items-center justify-between text-[14px] gap-2">
                                    <span class="font-bold truncate" style="color: var(--text-primary);">{{ $activeRental->customer_name }}</span>
                                    <code class="text-[13px] text-muted flex-shrink-0">{{ $activeRental->invoice_number }}</code>
                                </div>

                                <div class="flex items-baseline justify-between pt-1 gap-2">
                                    <div>
                                        <span class="text-[13px] font-semibold text-muted block" x-text="isOpenBill ? 'Durasi Open Bill' : 'Sisa Waktu Main'"></span>
                                        <span class="text-3xl font-extrabold font-mono-num tracking-tight"
                                              :style="isExpired ? 'color: var(--st-maint-tx);' : 'color: var(--text-primary);'"
                                              x-text="timerDisplay">--:--:--</span>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-[13px] font-semibold text-muted block">Estimasi Tagihan</span>
                                        <span class="text-[19px] font-extrabold font-mono-num"
                                              style="color: {{ $isBookedState ? 'var(--st-book-tx)' : 'var(--st-busy-tx)' }};"
                                              x-text="runningCostDisplay">
                                            Rp{{ number_format($activeRental->total_amount, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>

                                <div class="text-[13px] text-muted flex items-center justify-between pt-2 border-t ledger-border font-mono-num">
                                    <span>Mulai {{ $activeRental->start_time?->format('d M H.i') }}</span>
                                    <span>Selesai {{ $activeRental->end_time ? $activeRental->end_time->format('d M H.i') : 'Open Bill' }}</span>
                                </div>

                                @if($activeRental->fnbItems->count() > 0)
                                    <div class="text-[14px] pt-2 border-t ledger-border" style="color: var(--text-primary);">
                                        <span class="text-muted font-semibold">F&B:</span>
                                        @foreach($activeRental->fnbItems as $fi)
                                            <span>{{ $fi->qty }}x {{ $fi->fnbItem?->name }}{{ !$loop->last ? ',' : '' }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="mt-4 p-4 surface-subtle flex items-center justify-between text-[15px]">
                                <div>
                                    <span class="text-[13px] text-muted block">Main di Tempat</span>
                                    <span class="font-mono-num font-bold text-[16px]">Rp{{ number_format($unit->hourly_rate, 0, ',', '.') }}/jam</span>
                                </div>
                                <div class="text-right">
                                    <span class="text-[13px] text-muted block">Bawa Pulang</span>
                                    <span class="font-mono-num font-bold text-[16px]">Rp{{ number_format($unit->daily_rate, 0, ',', '.') }}/hari</span>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Card Actions -->
                    <div class="pt-3 border-t ledger-border flex flex-wrap items-center gap-2">
                        @if(!$activeRental && $unit->status === 'available')
                            @permission('rentals.create')
                            <button type="button"
                                @click="startModalUnit = {{ $unit->id }}; startUnitName = '{{ addslashes($unit->name) }}'; startHourlyRate = {{ $unit->hourly_rate }}; startDailyRate = {{ $unit->daily_rate }}; rentalType = '{{ $unit->service_mode === 'take_home' ? 'take_home' : 'onsite_package' }}'"
                                class="w-full btn-primary min-h-[42px]">
                                Mulai Sesi / Buat Sewa
                            </button>
                            @endpermission
                        @elseif($activeRental)
                            @permission('rentals.edit')
                            <button type="button"
                                @click="fnbModalRentalId = {{ $activeRental->id }}; fnbModalInvoice = '{{ $activeRental->invoice_number }} ({{ addslashes($unit->name) }})'"
                                class="btn-secondary !py-2 !px-3 !text-[12px] min-h-[40px]">
                                + F&B
                            </button>

                            @if($activeRental->rental_type !== 'onsite_open')
                                <form action="{{ route('rentals.extend', $activeRental) }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="add_hours" value="1">
                                    <input type="hidden" name="add_days" value="1">
                                    <button type="submit" class="btn-secondary !py-2 !px-3 !text-[12px] min-h-[40px]">
                                        +1 {{ $activeRental->rental_type === 'take_home' ? 'Hari' : 'Jam' }}
                                    </button>
                                </form>
                            @endif

                            @if(in_array($activeRental->status, ['pending_approval', 'booked']))
                                <form action="{{ route('rentals.verify', $activeRental) }}" method="POST" class="inline flex-1">
                                    @csrf
                                    <input type="hidden" name="action" value="start">
                                    <button type="submit" class="w-full btn-primary !py-2 !px-3 !text-[12px] min-h-[40px]">
                                        Aktifkan Main
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('rentals.complete', $activeRental) }}" method="POST" class="inline flex-1" onsubmit="return confirm('Selesaikan sesi & lunasi tagihan {{ $activeRental->invoice_number }}?')">
                                    @csrf
                                    <button type="submit" class="w-full btn-primary !py-2 !px-3 !text-[12px] min-h-[40px]">
                                        Selesai & Bayar
                                    </button>
                                </form>
                            @endif
                            @endpermission

                            <a href="{{ route('rentals.show', $activeRental) }}" class="btn-secondary !py-2 !px-3 !text-[12px] min-h-[40px]">
                                Detail
                            </a>
                        @else
                            <span class="text-[12px] text-muted py-1">Unit sedang dalam perawatan teknisi.</span>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>

    <!-- Modal: Mulai Sesi Billing / Sewa Baru -->
    <div x-show="startModalUnit !== null" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" role="dialog" aria-modal="true" aria-labelledby="modal_start_title" @keydown.escape.window="startModalUnit = null">
        <div class="surface-card max-w-lg w-full p-6 space-y-5 shadow-2xl" @click.outside="startModalUnit = null">
            <div class="flex items-start justify-between border-b ledger-border pb-4 gap-4">
                <div>
                    <h3 id="modal_start_title" class="text-lg font-bold" x-text="'Mulai Sesi: ' + startUnitName"></h3>
                    <p class="text-[13px] text-muted mt-0.5">Pilih Paket Jam, Open Bill, atau Sewa Bawa Pulang.</p>
                </div>
                <button type="button" @click="startModalUnit = null" class="btn-secondary !py-1.5 !px-3 !text-xs" aria-label="Tutup dialog">Tutup</button>
            </div>

            <form action="{{ route('rentals.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="playstation_unit_id" :value="startModalUnit">

                <div>
                    <label for="dash_rental_type" class="block text-xs font-semibold mb-1.5">Jenis Layanan</label>
                    <select id="dash_rental_type" name="rental_type" x-model="rentalType"
                        class="w-full px-3.5 py-2.5 input-ledger text-sm min-h-[44px]">
                        <option value="onsite_package">Main di Tempat : Paket Jam (Countdown Timer)</option>
                        <option value="onsite_open">Main di Tempat : Open Bill (Stopwatch Berjalan)</option>
                        <option value="take_home">Sewa Bawa Pulang : Harian (Wajib Jaminan KTP/SIM)</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="dash_cust_name" class="block text-xs font-semibold mb-1.5">Nama Pelanggan</label>
                        <input type="text" id="dash_cust_name" name="customer_name" required
                            placeholder="Nama pemain / penyewa"
                            class="w-full px-3.5 py-2 input-ledger text-sm min-h-[44px]">
                    </div>
                    <div>
                        <label for="dash_cust_phone" class="block text-xs font-semibold mb-1.5">No. WhatsApp / HP</label>
                        <input type="tel" id="dash_cust_phone" name="customer_phone" inputmode="tel"
                            placeholder="08xxxxxxxxxx"
                            class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num min-h-[44px]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3" x-show="rentalType === 'onsite_package'">
                    <div>
                        <label for="dash_dur_hours" class="block text-xs font-semibold mb-1.5">Durasi Main (Jam)</label>
                        <input type="number" id="dash_dur_hours" name="duration_hours" x-model.number="durationHours"
                            min="1" max="24" class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num min-h-[44px]">
                    </div>
                    <div>
                        <label for="dash_extra_stik" class="block text-xs font-semibold mb-1.5">Tambahan Stik (+Rp5.000)</label>
                        <input type="number" id="dash_extra_stik" name="extra_controllers" x-model.number="extraControllers" min="0" max="4"
                            class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num min-h-[44px]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3" x-show="rentalType === 'take_home'">
                    <div>
                        <label for="dash_dur_days" class="block text-xs font-semibold mb-1.5">Durasi Sewa (Hari)</label>
                        <input type="number" id="dash_dur_days" name="duration_days" x-model.number="durationDays"
                            min="1" max="30" class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num min-h-[44px]">
                    </div>
                    <div>
                        <label for="dash_collateral" class="block text-xs font-semibold mb-1.5">Jaminan Identitas Asli</label>
                        <select id="dash_collateral" name="collateral_type"
                            class="w-full px-3.5 py-2 input-ledger text-sm min-h-[44px]">
                            <option value="KTP">KTP Asli</option>
                            <option value="SIM">SIM A/C Asli</option>
                            <option value="Deposit">Deposit Tunai</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="dash_pay_method" class="block text-xs font-semibold mb-1.5">Metode Pembayaran</label>
                    <select id="dash_pay_method" name="payment_method"
                        class="w-full px-3.5 py-2 input-ledger text-sm min-h-[44px]">
                        <option value="cash">Tunai di Kasir (Cash)</option>
                        <option value="qris">QRIS Toko</option>
                        <option value="transfer">Transfer Bank</option>
                    </select>
                </div>

                <div class="p-4 surface-subtle flex items-center justify-between">
                    <span class="text-[13px] text-muted font-medium">Estimasi Tagihan Awal</span>
                    <span class="text-lg font-bold font-mono-num" x-text="formatRupiah(computedTotal())"></span>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="startModalUnit = null" class="btn-secondary">Batal</button>
                    <button type="submit" class="btn-primary">Aktifkan Sesi Sekarang</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Tambah Pesanan F&B ke Tagihan Aktif -->
    <div x-show="fnbModalRentalId !== null" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" role="dialog" aria-modal="true" aria-labelledby="modal_fnb_title" @keydown.escape.window="fnbModalRentalId = null">
        <div class="surface-card max-w-md w-full p-6 space-y-5 shadow-2xl" @click.outside="fnbModalRentalId = null">
            <div class="flex items-start justify-between border-b ledger-border pb-4 gap-4">
                <div>
                    <h3 id="modal_fnb_title" class="text-lg font-bold">Tambah Makanan & Minuman</h3>
                    <p class="text-[12px] text-muted font-mono-num mt-0.5" x-text="fnbModalInvoice"></p>
                </div>
                <button type="button" @click="fnbModalRentalId = null" class="btn-secondary !py-1.5 !px-3 !text-xs" aria-label="Tutup dialog">Tutup</button>
            </div>

            <form :action="'/admin/rentals/' + fnbModalRentalId + '/fnb'" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="modal_fnb_item" class="block text-xs font-semibold mb-1.5">Pilih Menu F&B</label>
                    <select id="modal_fnb_item" name="fnb_item_id" required
                        class="w-full px-3.5 py-2.5 input-ledger text-sm min-h-[44px]">
                        @foreach($fnbItems as $fnb)
                            <option value="{{ $fnb->id }}">
                                {{ $fnb->name }} : Rp{{ number_format($fnb->price, 0, ',', '.') }} (Stok: {{ $fnb->stock }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="modal_fnb_qty" class="block text-xs font-semibold mb-1.5">Jumlah Porsi / Pcs</label>
                    <input type="number" id="modal_fnb_qty" name="qty" value="1" min="1" max="30" required
                        inputmode="numeric" class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num min-h-[44px]">
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="fnbModalRentalId = null" class="btn-secondary">Batal</button>
                    <button type="submit" class="btn-primary">Tambahkan ke Tagihan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function liveSessionTimer({ startIso, endIso, isOpenBill, hourlyRate, fnbAmount, baseTotal }) {
        return {
            isOpenBill: Boolean(isOpenBill),
            timerDisplay: '00:00:00',
            runningCostDisplay: 'Rp' + Number(baseTotal || 0).toLocaleString('id-ID'),
            isExpired: false,
            initTimer() {
                this.tick();
                setInterval(() => this.tick(), 1000);
            },
            tick() {
                const now = Date.now();
                const startMs = startIso ? new Date(startIso).getTime() : now;

                if (isOpenBill || !endIso) {
                    const elapsedSec = Math.max(0, Math.floor((now - startMs) / 1000));
                    this.timerDisplay = this.formatHms(elapsedSec);
                    const halfHours = Math.max(2, Math.ceil((elapsedSec / 60) / 30));
                    const estBase = Math.round(halfHours * 0.5 * hourlyRate);
                    this.runningCostDisplay = 'Rp' + Number(estBase + fnbAmount).toLocaleString('id-ID');
                    return;
                }

                const endMs = new Date(endIso).getTime();
                const diffSec = Math.floor((endMs - now) / 1000);

                if (diffSec <= 0) {
                    this.isExpired = true;
                    this.timerDisplay = 'LEWAT (+' + this.formatHms(Math.abs(diffSec)) + ')';
                } else {
                    this.isExpired = false;
                    this.timerDisplay = this.formatHms(diffSec);
                }
            },
            formatHms(totalSeconds) {
                const h = Math.floor(totalSeconds / 3600);
                const m = Math.floor((totalSeconds % 3600) / 60);
                const s = totalSeconds % 60;
                return [h, m, s].map(v => String(v).padStart(2, '0')).join(':');
            }
        };
    }
</script>
@endsection
