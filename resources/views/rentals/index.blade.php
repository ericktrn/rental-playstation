@extends('layouts.app')

@section('title', 'Transaksi Rental & Booking')
@section('header', 'Buku Transaksi Billing, Booking & Sewa Bawa Pulang (CRUD #4)')

@section('content')
<div class="space-y-6" x-data="{ showCreate: false, rentalType: 'onsite_package' }">
    <div class="surface-card rounded-[10px] p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <form action="{{ route('rentals.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <div>
                <label for="s_inv" class="sr-only">Cari Invoice atau Pelanggan</label>
                <input type="text" id="s_inv" name="search" value="{{ request('search') }}"
                    placeholder="Cari No. Invoice / Nama / HP..."
                    class="w-60 px-3.5 py-2 input-ledger text-sm min-h-[42px]">
            </div>
            <div>
                <label for="f_rtype" class="sr-only">Tipe Sewa</label>
                <select id="f_rtype" name="rental_type" class="px-3.5 py-2 input-ledger text-sm min-h-[42px]">
                    <option value="">Semua Tipe Layanan</option>
                    <option value="onsite_package" {{ request('rental_type') === 'onsite_package' ? 'selected' : '' }}>Main di Tempat (Paket Jam)</option>
                    <option value="onsite_open" {{ request('rental_type') === 'onsite_open' ? 'selected' : '' }}>Main di Tempat (Open Bill)</option>
                    <option value="online_booking_onsite" {{ request('rental_type') === 'online_booking_onsite' ? 'selected' : '' }}>Booking Online (Main di Tempat)</option>
                    <option value="take_home" {{ request('rental_type') === 'take_home' ? 'selected' : '' }}>Sewa Bawa Pulang (Take-Home)</option>
                </select>
            </div>
            <div>
                <label for="f_rstatus" class="sr-only">Status Transaksi</label>
                <select id="f_rstatus" name="status" class="px-3.5 py-2 input-ledger text-sm min-h-[42px]">
                    <option value="">Semua Status</option>
                    <option value="pending_approval" {{ request('status') === 'pending_approval' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                    <option value="booked" {{ request('status') === 'booked' ? 'selected' : '' }}>Terjadwal (Booked)</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Sedang Berjalan (Active)</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai (Completed)</option>
                </select>
            </div>
            <button type="submit" class="px-4 py-2 rounded-[6px] btn-secondary text-sm font-bold min-h-[42px]">
                Terapkan Filter
            </button>
        </form>

        @permission('rentals.create')
        <button type="button" @click="showCreate = !showCreate" class="px-4 py-2.5 rounded-[6px] btn-primary text-xs font-bold min-h-[42px] self-start lg:self-auto">
            + Buat Transaksi / Sesi Baru
        </button>
        @endpermission
    </div>

    @permission('rentals.create')
    <div x-show="showCreate" x-cloak class="surface-card rounded-[10px] p-6">
        <h2 class="text-base font-extrabold">Input Transaksi Billing / Booking / Sewa Bawa Pulang</h2>
        <form action="{{ route('rentals.store') }}" method="POST" class="mt-4 space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <label for="r_unit" class="block text-xs font-bold mb-1">Pilih Unit / Booth PS</label>
                    <select id="r_unit" name="playstation_unit_id" required class="w-full px-3.5 py-2 input-ledger text-sm">
                        @foreach($units as $u)
                            <option value="{{ $u->id }}">
                                [{{ $u->code }}] {{ $u->name }} : Rp{{ number_format($u->hourly_rate, 0, ',', '.') }}/jam
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="r_type" class="block text-xs font-bold mb-1">Tipe Transaksi</label>
                    <select id="r_type" name="rental_type" x-model="rentalType" required class="w-full px-3.5 py-2 input-ledger text-sm">
                        <option value="onsite_package">Main di Tempat (Paket Jam)</option>
                        <option value="onsite_open">Main di Tempat (Open Bill)</option>
                        <option value="online_booking_onsite">Booking Jadwal Main</option>
                        <option value="take_home">Sewa Bawa Pulang (Harian)</option>
                    </select>
                </div>
                <div>
                    <label for="r_cname" class="block text-xs font-bold mb-1">Nama Pelanggan</label>
                    <input type="text" id="r_cname" name="customer_name" required placeholder="Nama lengkap pelanggan"
                        class="w-full px-3.5 py-2 input-ledger text-sm">
                </div>
                <div>
                    <label for="r_cphone" class="block text-xs font-bold mb-1">Nomor WhatsApp / HP</label>
                    <input type="tel" id="r_cphone" name="customer_phone" inputmode="tel" placeholder="081234567890"
                        class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-5 gap-4">
                <div>
                    <label for="r_start" class="block text-xs font-bold mb-1">Waktu Mulai</label>
                    <input type="datetime-local" id="r_start" name="start_time" value="{{ now()->format('Y-m-d\TH:i') }}"
                        class="w-full px-3 py-2 input-ledger text-xs font-mono-num">
                </div>
                <div x-show="rentalType !== 'take_home' && rentalType !== 'onsite_open'">
                    <label for="r_hours" class="block text-xs font-bold mb-1">Durasi (Jam)</label>
                    <input type="number" id="r_hours" name="duration_hours" value="2" min="1" max="24"
                        class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num">
                </div>
                <div x-show="rentalType === 'take_home'">
                    <label for="r_days" class="block text-xs font-bold mb-1">Durasi (Hari)</label>
                    <input type="number" id="r_days" name="duration_days" value="1" min="1" max="30"
                        class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num">
                </div>
                <div>
                    <label for="r_col" class="block text-xs font-bold mb-1">Jaminan Identitas</label>
                    <select id="r_col" name="collateral_type" class="w-full px-3.5 py-2 input-ledger text-sm">
                        <option value="None">Tanpa Jaminan (Main di Tempat)</option>
                        <option value="KTP">KTP Asli</option>
                        <option value="SIM">SIM Asli</option>
                        <option value="Kartu Pelajar">Kartu Pelajar</option>
                        <option value="Deposit">Deposit Tunai</option>
                    </select>
                </div>
                <div>
                    <label for="r_pay" class="block text-xs font-bold mb-1">Metode Bayar</label>
                    <select id="r_pay" name="payment_method" class="w-full px-3.5 py-2 input-ledger text-sm">
                        <option value="cash">Tunai (Cash)</option>
                        <option value="qris">QRIS</option>
                        <option value="transfer">Transfer Bank</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" @click="showCreate = false" class="px-4 py-2 rounded-[6px] btn-secondary text-xs font-bold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-[6px] btn-primary text-xs font-bold">Simpan Transaksi</button>
            </div>
        </form>
    </div>
    @endpermission

    <div class="surface-card rounded-[10px] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="surface-subtle border-b ledger-border text-xs font-mono-num uppercase text-muted">
                        <th class="py-3.5 px-5">No. Invoice & Pelanggan</th>
                        <th class="py-3.5 px-4">Unit PS & Tipe</th>
                        <th class="py-3.5 px-4">Jadwal & Durasi</th>
                        <th class="py-3.5 px-4 text-right">Total Tagihan</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi CRUD</th>
                    </tr>
                </thead>
                <tbody class="divide-y ledger-border text-sm">
                    @forelse($rentals as $r)
                        @php
                            $typeLabel = match($r->rental_type) {
                                'onsite_package' => 'Main di Tempat (Paket)',
                                'onsite_open' => 'Main di Tempat (Open Bill)',
                                'online_booking_onsite' => 'Booking Online',
                                'take_home' => 'Sewa Bawa Pulang',
                                default => $r->rental_type,
                            };
                            $statusBadge = match($r->status) {
                                'active' => 'stamp-busy',
                                'booked' => 'stamp-booked',
                                'pending_approval' => 'stamp-booked',
                                'completed' => 'stamp-available',
                                'overdue' => 'stamp-maint',
                                default => 'surface-subtle',
                            };
                        @endphp
                        <tr>
                            <td class="py-4 px-5">
                                <a href="{{ route('rentals.show', $r) }}" class="font-mono-num text-xs font-bold hover:underline" style="color: var(--accent)">{{ $r->invoice_number }}</a>
                                <p class="font-bold mt-0.5">{{ $r->customer_name }}</p>
                                <p class="text-xs text-muted font-mono-num">{{ $r->customer_phone ?: '-' }} {{ $r->collateral_type !== 'None' ? '· Jaminan: ' . $r->collateral_type : '' }}</p>
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-bold">{{ $r->unit?->name ?? '-' }}</p>
                                <span class="text-xs text-muted">{{ $typeLabel }}</span>
                            </td>
                            <td class="py-4 px-4 text-xs font-mono-num">
                                <p>Mulai: {{ $r->start_time?->format('d M Y H.i') }}</p>
                                <p class="text-muted">Selesai: {{ $r->end_time ? $r->end_time->format('d M Y H.i') : 'Open Bill' }}</p>
                                @if($r->duration_days)
                                    <span class="font-bold">{{ $r->duration_days }} Hari</span>
                                @elseif($r->duration_hours)
                                    <span class="font-bold">{{ $r->duration_hours }} Jam</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-right font-mono-num">
                                <p class="font-extrabold">Rp{{ number_format($r->total_amount, 0, ',', '.') }}</p>
                                <p class="text-xs text-muted">
                                    {{ strtoupper($r->payment_method) }} · {{ $r->payment_status === 'paid' ? 'LUNAS' : 'BELUM LUNAS' }}
                                </p>
                                @if($r->late_fee > 0)
                                    <p class="text-[11px] font-bold" style="color: var(--st-maint-tx)">Denda: Rp{{ number_format($r->late_fee, 0, ',', '.') }}</p>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-1 text-xs font-mono-num font-bold rounded-[4px] {{ $statusBadge }}">
                                    {{ strtoupper(str_replace('_', ' ', $r->status)) }}
                                </span>
                            </td>
                            <td class="py-4 px-5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('rentals.show', $r) }}" class="px-2.5 py-1.5 rounded-[6px] btn-secondary text-xs font-bold">
                                        Kelola
                                    </a>
                                    <a href="{{ route('rentals.receipt', $r) }}" class="px-2.5 py-1.5 rounded-[6px] btn-secondary text-xs font-bold">
                                        Struk
                                    </a>

                                    @permission('rentals.edit')
                                    @if(in_array($r->status, ['active', 'overdue', 'booked']))
                                        <form action="{{ route('rentals.complete', $r) }}" method="POST" onsubmit="return confirm('Selesaikan & lunasi {{ $r->invoice_number }}?')">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1.5 rounded-[6px] btn-primary text-xs font-bold">
                                                Selesai
                                            </button>
                                        </form>
                                    @endif
                                    @endpermission

                                    @permission('rentals.delete')
                                    <form action="{{ route('rentals.destroy', $r) }}" method="POST" onsubmit="return confirm('Hapus transaksi {{ $r->invoice_number }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-[6px] stamp-maint text-xs font-bold">
                                            Hapus
                                        </button>
                                    </form>
                                    @endpermission
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-muted text-sm">
                                Belum ada transaksi rental atau booking. Gunakan tombol "+ Buat Transaksi / Sesi Baru" untuk mencatat transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
