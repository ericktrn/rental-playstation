@extends('layouts.app')

@section('title', 'Detail Transaksi ' . $rental->invoice_number)
@section('header', 'Detail & Kelola Transaksi ' . $rental->invoice_number)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-7 space-y-6">
        <div class="surface-card rounded-[10px] p-6 space-y-5">
            <div class="flex items-center justify-between border-b ledger-border pb-4">
                <div>
                    <code class="text-xs font-mono-num font-bold">{{ $rental->invoice_number }}</code>
                    <h2 class="text-xl font-extrabold mt-0.5">{{ $rental->customer_name }}</h2>
                    <p class="text-xs text-muted">{{ $rental->unit?->name }} ({{ $rental->unit?->code }})</p>
                </div>
                <a href="{{ route('rentals.receipt', $rental) }}" class="px-3.5 py-2 rounded-[6px] btn-secondary text-xs font-bold">
                    Cetak Struk
                </a>
            </div>

            <form action="{{ route('rentals.update', $rental) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="sr_name" class="block text-xs font-bold mb-1">Nama Pelanggan</label>
                        <input type="text" id="sr_name" name="customer_name" value="{{ $rental->customer_name }}" required
                            class="w-full px-3.5 py-2 input-ledger text-sm">
                    </div>
                    <div>
                        <label for="sr_phone" class="block text-xs font-bold mb-1">No. WhatsApp / Telepon</label>
                        <input type="tel" id="sr_phone" name="customer_phone" value="{{ $rental->customer_phone }}"
                            class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="sr_nik" class="block text-xs font-bold mb-1">NIK KTP / Identitas</label>
                        <input type="text" id="sr_nik" name="customer_nik" value="{{ $rental->customer_nik }}"
                            class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num">
                    </div>
                    <div>
                        <label for="sr_col" class="block text-xs font-bold mb-1">Jaminan Identitas</label>
                        <select id="sr_col" name="collateral_type" class="w-full px-3.5 py-2 input-ledger text-sm">
                            @foreach(['None', 'KTP', 'SIM', 'Kartu Pelajar', 'Deposit'] as $c)
                                <option value="{{ $c }}" {{ $rental->collateral_type === $c ? 'selected' : '' }}>{{ $c }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="sr_status" class="block text-xs font-bold mb-1">Status Sesi / Rental</label>
                        <select id="sr_status" name="status" class="w-full px-3.5 py-2 input-ledger text-sm">
                            @foreach(['pending_approval', 'booked', 'active', 'completed', 'overdue', 'cancelled'] as $st)
                                <option value="{{ $st }}" {{ $rental->status === $st ? 'selected' : '' }}>{{ strtoupper(str_replace('_', ' ', $st)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="sr_pstatus" class="block text-xs font-bold mb-1">Status Pembayaran</label>
                        <select id="sr_pstatus" name="payment_status" class="w-full px-3.5 py-2 input-ledger text-sm">
                            @foreach(['unpaid', 'waiting_verification', 'paid', 'refunded'] as $ps)
                                <option value="{{ $ps }}" {{ $rental->payment_status === $ps ? 'selected' : '' }}>{{ strtoupper($ps) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="sr_pmethod" class="block text-xs font-bold mb-1">Metode Pembayaran</label>
                        <select id="sr_pmethod" name="payment_method" class="w-full px-3.5 py-2 input-ledger text-sm">
                            @foreach(['cash', 'qris', 'transfer'] as $pm)
                                <option value="{{ $pm }}" {{ $rental->payment_method === $pm ? 'selected' : '' }}>{{ strtoupper($pm) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="sr_late" class="block text-xs font-bold mb-1">Denda Keterlambatan (Rp)</label>
                        <input type="number" id="sr_late" name="late_fee" value="{{ $rental->late_fee }}" min="0"
                            class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num">
                    </div>
                    <div>
                        <label for="sr_disc" class="block text-xs font-bold mb-1">Potongan / Diskon (Rp)</label>
                        <input type="number" id="sr_disc" name="discount_amount" value="{{ $rental->discount_amount }}" min="0"
                            class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num">
                    </div>
                </div>

                <div>
                    <label for="sr_notes" class="block text-xs font-bold mb-1">Catatan</label>
                    <textarea id="sr_notes" name="notes" rows="2" class="w-full px-3.5 py-2 input-ledger text-sm">{{ $rental->notes }}</textarea>
                </div>

                @permission('rentals.edit')
                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-[6px] btn-primary text-xs font-bold">
                        Simpan Perubahan Transaksi
                    </button>
                </div>
                @endpermission
            </form>
        </div>
    </div>

    <div class="lg:col-span-5 space-y-6">
        <div class="surface-card rounded-[10px] p-6 space-y-4">
            <h3 class="text-base font-extrabold">Tiket Rincian Tagihan & Waktu</h3>

            <dl class="space-y-2.5 text-sm">
                <div class="flex justify-between">
                    <dt class="text-muted">Waktu Mulai</dt>
                    <dd class="font-mono-num font-semibold">{{ $rental->start_time?->format('d M Y · H.i') }} WIB</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-muted">Jadwal Selesai</dt>
                    <dd class="font-mono-num font-semibold">{{ $rental->end_time ? $rental->end_time->format('d M Y · H.i') . ' WIB' : 'Open Bill' }}</dd>
                </div>
                <div class="flex justify-between pt-2.5 ticket-divider">
                    <dt class="text-muted">Tarif Sewa Konsol</dt>
                    <dd class="font-mono-num font-semibold">Rp{{ number_format($rental->base_amount, 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-muted">Tambahan Stik ({{ $rental->extra_controllers }}x)</dt>
                    <dd class="font-mono-num font-semibold">Rp{{ number_format($rental->extra_amount, 0, ',', '.') }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-muted">Subtotal Makanan & Minuman (F&B)</dt>
                    <dd class="font-mono-num font-semibold">Rp{{ number_format($rental->fnb_amount, 0, ',', '.') }}</dd>
                </div>
                @if($rental->late_fee > 0)
                <div class="flex justify-between font-bold" style="color: var(--st-maint-tx)">
                    <dt>Denda Keterlambatan</dt>
                    <dd class="font-mono-num">+Rp{{ number_format($rental->late_fee, 0, ',', '.') }}</dd>
                </div>
                @endif
                @if($rental->discount_amount > 0)
                <div class="flex justify-between font-bold" style="color: var(--st-avail-tx)">
                    <dt>Diskon</dt>
                    <dd class="font-mono-num">-Rp{{ number_format($rental->discount_amount, 0, ',', '.') }}</dd>
                </div>
                @endif
                <div class="flex justify-between pt-3 ticket-divider text-base font-extrabold">
                    <dt>Total Tagihan</dt>
                    <dd class="font-mono-num">Rp{{ number_format($rental->total_amount, 0, ',', '.') }}</dd>
                </div>
            </dl>

            @permission('rentals.edit')
            @if($rental->status !== 'completed')
                <div class="pt-3 ticket-divider flex flex-wrap gap-2">
                    @if(in_array($rental->status, ['pending_approval', 'booked']))
                        <form action="{{ route('rentals.verify', $rental) }}" method="POST" class="flex-1">
                            @csrf
                            <input type="hidden" name="action" value="start">
                            <button type="submit" class="w-full py-2.5 px-4 rounded-[6px] stamp-booked text-xs font-bold">
                                Verifikasi & Aktifkan Sesi
                            </button>
                        </form>
                    @endif
                    <form action="{{ route('rentals.complete', $rental) }}" method="POST" class="flex-1">
                        @csrf
                        <button type="submit" class="w-full py-2.5 px-4 rounded-[6px] btn-primary text-xs font-bold">
                            Selesaikan & Lunasi Tagihan
                        </button>
                    </form>
                </div>
            @endif
            @endpermission
        </div>

        <div class="surface-card rounded-[10px] p-6 space-y-4">
            <h3 class="text-base font-extrabold">Pesanan F&B pada Booth Ini</h3>
            <div class="space-y-2">
                @forelse($rental->fnbItems as $line)
                    <div class="flex items-center justify-between text-xs py-1.5 border-b ledger-border">
                        <span class="font-semibold">{{ $line->qty }}x {{ $line->fnbItem?->name }}</span>
                        <span class="font-mono-num font-bold">Rp{{ number_format($line->subtotal, 0, ',', '.') }}</span>
                    </div>
                @empty
                    <p class="text-xs text-muted">Belum ada pesanan F&B pada transaksi ini.</p>
                @endforelse
            </div>

            @permission('rentals.edit')
            <form action="{{ route('rentals.fnb.add', $rental) }}" method="POST" class="pt-2 space-y-3">
                @csrf
                <div class="grid grid-cols-3 gap-2">
                    <div class="col-span-2">
                        <label for="add_fnb_select" class="sr-only">Pilih Menu</label>
                        <select id="add_fnb_select" name="fnb_item_id" required class="w-full px-3 py-2 input-ledger text-xs">
                            @foreach($fnbItems as $f)
                                <option value="{{ $f->id }}">{{ $f->name }} (Rp{{ number_format($f->price, 0, ',', '.') }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="add_fnb_qty" class="sr-only">Jumlah</label>
                        <input type="number" id="add_fnb_qty" name="qty" value="1" min="1" required
                            class="w-full px-3 py-2 input-ledger text-xs font-mono-num">
                    </div>
                </div>
                <button type="submit" class="w-full py-2 rounded-[6px] btn-secondary text-xs font-bold">
                    + Tambah Menu F&B
                </button>
            </form>
            @endpermission
        </div>
    </div>
</div>
@endsection
