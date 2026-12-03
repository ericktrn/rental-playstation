@extends('layouts.public')

@section('title', 'Tiket & Riwayat Sewa Saya')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b ledger-border pb-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight">Tiket & Riwayat Sewa Saya</h1>
            <p class="text-sm text-muted">Daftar booking jam main di tempat dan penyewaan konsol bawa pulang atas nama akun Anda.</p>
        </div>
        <a href="{{ route('portal.booking') }}" class="px-4 py-2.5 rounded-[6px] btn-primary text-xs font-bold self-start sm:self-auto min-h-[44px] inline-flex items-center">
            Buat Pesanan Baru
        </a>
    </div>

    <div class="space-y-4">
        @forelse($rentals as $r)
            <article class="surface-card rounded-[10px] p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <code class="px-2 py-0.5 text-xs font-bold rounded-[4px] surface-subtle">{{ $r->invoice_number }}</code>
                        <span class="px-2 py-0.5 text-xs font-semibold rounded-[4px] surface-subtle">
                            {{ $r->rental_type === 'take_home' ? 'Sewa Bawa Pulang' : 'Booking Main di Tempat' }}
                        </span>
                        <span class="px-2.5 py-0.5 text-xs font-mono-num font-bold rounded-[4px] {{ in_array($r->status, ['active', 'completed']) ? 'stamp-available' : ($r->status === 'cancelled' ? 'stamp-maint' : 'stamp-booked') }}">
                            {{ strtoupper(str_replace('_', ' ', $r->status)) }}
                        </span>
                    </div>
                    <h2 class="text-lg font-extrabold">{{ $r->unit?->name }} ({{ $r->unit?->code }})</h2>
                    <p class="text-xs text-muted font-mono-num">
                        Jadwal: {{ $r->start_time?->format('d M Y · H.i') }} WIB s/d {{ $r->end_time?->format('d M Y · H.i') }} WIB
                        ({{ $r->duration_days ? $r->duration_days . ' Hari' : ($r->duration_hours ?? 1) . ' Jam' }})
                    </p>
                    @if($r->notes)
                        <p class="text-xs text-muted">Catatan: {{ $r->notes }}</p>
                    @endif
                </div>

                <div class="flex flex-col sm:flex-row lg:flex-col items-start sm:items-center lg:items-end justify-between gap-3 pt-3 lg:pt-0 ticket-divider lg:border-t-0">
                    <div class="lg:text-right">
                        <span class="text-xs text-muted block">Total Tagihan ({{ strtoupper($r->payment_method) }})</span>
                        <span class="text-xl font-extrabold font-mono-num">Rp{{ number_format($r->total_amount, 0, ',', '.') }}</span>
                    </div>

                    @if($r->status === 'pending_approval')
                        <form action="{{ route('portal.my-rentals.cancel', $r) }}" method="POST" onsubmit="return confirm('Batalkan pesanan {{ $r->invoice_number }}?')">
                            @csrf
                            <button type="submit" class="px-3.5 py-2 rounded-[6px] stamp-maint text-xs font-bold min-h-[40px]">
                                Batalkan Pesanan
                            </button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <div class="surface-card rounded-[10px] p-10 text-center space-y-3">
                <p class="text-base font-bold">Belum ada tiket pemesanan atau penyewaan</p>
                <p class="text-xs text-muted max-w-md mx-auto">Pilih booth PS4/PS5 yang kosong di papan ketersediaan atau ajukan sewa konsol harian dibawa pulang, lalu tiket pesanan Anda akan tercatat di halaman ini.</p>
                <div class="pt-2">
                    <a href="{{ route('portal.booking') }}" class="px-5 py-2.5 rounded-[6px] btn-primary text-xs font-bold min-h-[44px] inline-flex items-center">
                        Pesan Unit Sekarang
                    </a>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
