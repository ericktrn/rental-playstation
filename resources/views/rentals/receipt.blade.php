@extends('layouts.app')

@section('title', 'Struk ' . $rental->invoice_number)
@section('header', 'Struk & Invoice Transaksi Rental PlayStation')

@section('content')
<div class="max-w-lg mx-auto surface-card rounded-[10px] p-6 sm:p-8 space-y-6">
    <div class="text-center border-b ledger-border pb-5">
        <p class="text-xs font-mono-num font-bold text-muted">△ ○ × □</p>
        <h2 class="text-lg font-extrabold mt-1">PS RENTAL HUB</h2>
        <p class="text-xs text-muted">Billing Booth Main di Tempat & Sewa Konsol Bawa Pulang</p>
        <code class="inline-block mt-2 px-3 py-1 rounded-[4px] surface-subtle text-xs font-mono-num font-bold">
            {{ $rental->invoice_number }}
        </code>
    </div>

    <dl class="space-y-2 text-xs">
        <div class="flex justify-between">
            <dt class="text-muted">Pelanggan</dt>
            <dd class="font-bold">{{ $rental->customer_name }} ({{ $rental->customer_phone ?: '-' }})</dd>
        </div>
        <div class="flex justify-between">
            <dt class="text-muted">Unit / Konsol</dt>
            <dd class="font-bold">{{ $rental->unit?->name }} [{{ $rental->unit?->code }}]</dd>
        </div>
        <div class="flex justify-between">
            <dt class="text-muted">Waktu Mulai</dt>
            <dd class="font-mono-num">{{ $rental->start_time?->format('d M Y · H.i') }} WIB</dd>
        </div>
        <div class="flex justify-between">
            <dt class="text-muted">Waktu Selesai</dt>
            <dd class="font-mono-num">{{ ($rental->actual_end_time ?? $rental->end_time)?->format('d M Y · H.i') ?? 'Open Bill' }} WIB</dd>
        </div>
        <div class="flex justify-between">
            <dt class="text-muted">Kasir / Petugas</dt>
            <dd>{{ $rental->handler?->name ?? 'Sistem Online' }}</dd>
        </div>
    </dl>

    <div class="py-4 ticket-divider border-b ledger-border space-y-2 text-xs">
        <div class="flex justify-between">
            <span>Sewa Unit ({{ $rental->duration_days ? $rental->duration_days . ' Hari' : ($rental->duration_hours ?? 1) . ' Jam' }})</span>
            <span class="font-mono-num font-bold">Rp{{ number_format($rental->base_amount, 0, ',', '.') }}</span>
        </div>
        @if($rental->extra_amount > 0)
            <div class="flex justify-between">
                <span>Tambahan Stik ({{ $rental->extra_controllers }}x)</span>
                <span class="font-mono-num font-bold">Rp{{ number_format($rental->extra_amount, 0, ',', '.') }}</span>
            </div>
        @endif
        @foreach($rental->fnbItems as $fi)
            <div class="flex justify-between">
                <span>{{ $fi->qty }}x {{ $fi->fnbItem?->name }}</span>
                <span class="font-mono-num font-bold">Rp{{ number_format($fi->subtotal, 0, ',', '.') }}</span>
            </div>
        @endforeach
        @if($rental->late_fee > 0)
            <div class="flex justify-between font-bold" style="color: var(--st-maint-tx)">
                <span>Denda Keterlambatan</span>
                <span class="font-mono-num">Rp{{ number_format($rental->late_fee, 0, ',', '.') }}</span>
            </div>
        @endif
    </div>

    <div class="flex items-center justify-between text-base font-extrabold">
        <span>TOTAL PEMBAYARAN</span>
        <span class="font-mono-num">Rp{{ number_format($rental->total_amount, 0, ',', '.') }}</span>
    </div>

    <div class="flex items-center justify-between pt-4 border-t ledger-border">
        <a href="{{ route('rentals.index') }}" class="px-4 py-2 rounded-[6px] btn-secondary text-xs font-bold">Kembali ke Daftar</a>
        <button type="button" onclick="window.print()" class="px-5 py-2.5 rounded-[6px] btn-primary text-xs font-bold">
            Cetak Struk (Print)
        </button>
    </div>
</div>
@endsection
