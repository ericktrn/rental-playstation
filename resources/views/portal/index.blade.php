@extends('layouts.public')

@section('title', 'Booking Booth PS5 & Sewa Konsol Bawa Pulang')

@section('content')
@php
    $onsiteUnits = $units->whereIn('service_mode', ['onsite', 'both']);
    $takeHomeUnits = $units->whereIn('service_mode', ['take_home', 'both']);
    $availableCount = $units->where('status', 'available')->count();
    $minHourly = $onsiteUnits->min('hourly_rate') ?? 10000;
    $minDaily = $takeHomeUnits->min('daily_rate') ?? 130000;
@endphp

<!-- 1. ASYMMETRIC EDITORIAL HERO (Fits above the fold, max 3 text elements + real lounge photography) -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-14 lg:pt-14 lg:pb-20">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
        <!-- Left Copy Stack (No eyebrow pill, max 2-line desktop H1, concise subtext, 2 CTAs) -->
        <div class="lg:col-span-6 space-y-6">
            <h1 class="text-4xl sm:text-5xl lg:text-[54px] font-extrabold tracking-tight leading-[1.08]">
                Main di booth tanpa antre, atau sewa PS5 ke rumah.
            </h1>

            <p class="text-[18px] text-muted leading-relaxed max-w-[46ch]">
                Pantau booth PS4 dan PS5 yang kosong langsung dari meja kasir, kunci jadwal mabar bersama teman, atau pesan paket konsol harian.
            </p>

            <div class="flex flex-wrap items-center gap-3.5 pt-2">
                <a href="{{ route('portal.booking', ['mode' => 'online_booking_onsite']) }}" class="btn-primary min-h-[52px] px-7 !text-[16px]">
                    Booking Booth Main
                </a>
                <a href="{{ route('portal.booking', ['mode' => 'take_home']) }}" class="btn-secondary min-h-[52px] px-7 !text-[16px]">
                    Sewa Bawa Pulang
                </a>
            </div>
        </div>

        <!-- Right Real Lounge Photograph + Grounded Live Availability Bar -->
        <div class="lg:col-span-6 space-y-3">
            <div class="overflow-hidden rounded-[14px] border ledger-border" style="background-color: var(--bg-subtle);">
                <img src="{{ asset('images/hero-lounge.jpg') }}"
                     alt="Ruang booth PlayStation 5 dengan layar OLED 65 inci, sofa nyaman, dan dua stik DualSense di meja"
                     width="1280"
                     height="720"
                     fetchpriority="high"
                     class="w-full aspect-[16/10] object-cover block">
            </div>

            <!-- Real Database Availability Strip (No fake metrics) -->
            <div class="surface-card px-5 py-4 grid grid-cols-3 divide-x divide-[var(--border-base)] text-left">
                <div class="pr-4">
                    <span class="text-[13px] font-medium text-muted block">Unit Siap Main</span>
                    <strong class="text-[18px] font-bold font-mono-num">{{ $availableCount }}/{{ $units->count() }} Unit</strong>
                </div>
                <div class="px-4">
                    <span class="text-[13px] font-medium text-muted block">Tarif Main Booth</span>
                    <strong class="text-[18px] font-bold font-mono-num">Rp{{ number_format($minHourly, 0, ',', '.') }}/jam</strong>
                </div>
                <div class="pl-4">
                    <span class="text-[13px] font-medium text-muted block">Sewa Bawa Pulang</span>
                    <strong class="text-[18px] font-bold font-mono-num">Rp{{ number_format($minDaily, 0, ',', '.') }}/hari</strong>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. LIVE BOOTH & TARIFF BOARD (Filterable real-time floor status from MySQL) -->
<section id="booth-tersedia" style="background-color: var(--bg-surface); border-top: 1px solid var(--border-base); border-bottom: 1px solid var(--border-base);" class="py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8" x-data="{ filter: 'all' }">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="max-w-xl">
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Ketersediaan booth main di tempat</h2>
                <p class="text-[16.5px] text-muted mt-2">
                    Status diperbarui langsung oleh sistem kasir. Pilih unit yang tersedia untuk mengunci jam main tanpa menunggu.
                </p>
            </div>

            <!-- Functional Filter Controls -->
            <div class="flex flex-wrap items-center gap-1.5 p-1.5 rounded-[10px] surface-subtle self-start md:self-auto" role="tablist" aria-label="Filter daftar booth">
                <button type="button" role="tab" :aria-selected="filter === 'all'" @click="filter = 'all'"
                        class="px-4 py-2 rounded-[8px] text-[14.5px] font-semibold transition-colors"
                        :style="filter === 'all' ? 'background-color: var(--bg-surface); color: var(--text-primary); box-shadow: var(--shadow-subtle);' : 'color: var(--text-secondary);'">
                    Semua ({{ $onsiteUnits->count() }})
                </button>
                <button type="button" role="tab" :aria-selected="filter === 'available'" @click="filter = 'available'"
                        class="px-4 py-2 rounded-[8px] text-[14.5px] font-semibold transition-colors"
                        :style="filter === 'available' ? 'background-color: var(--bg-surface); color: var(--text-primary); box-shadow: var(--shadow-subtle);' : 'color: var(--text-secondary);'">
                    Tersedia
                </button>
                <button type="button" role="tab" :aria-selected="filter === 'PS5'" @click="filter = 'PS5'"
                        class="px-4 py-2 rounded-[8px] text-[14.5px] font-semibold transition-colors"
                        :style="filter === 'PS5' ? 'background-color: var(--bg-surface); color: var(--text-primary); box-shadow: var(--shadow-subtle);' : 'color: var(--text-secondary);'">
                    PS5
                </button>
                <button type="button" role="tab" :aria-selected="filter === 'PS4'" @click="filter = 'PS4'"
                        class="px-4 py-2 rounded-[8px] text-[14.5px] font-semibold transition-colors"
                        :style="filter === 'PS4' ? 'background-color: var(--bg-surface); color: var(--text-primary); box-shadow: var(--shadow-subtle);' : 'color: var(--text-secondary);'">
                    PS4
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($onsiteUnits as $unit)
                <article class="surface-card p-5 flex flex-col justify-between gap-5"
                         style="background-color: var(--bg-canvas);"
                         x-show="filter === 'all' || (filter === 'available' && '{{ $unit->status }}' === 'available') || (filter === 'PS5' && '{{ str_contains($unit->console_type, 'PS5') ? 'PS5' : 'PS4' }}' === 'PS5') || (filter === 'PS4' && '{{ str_contains($unit->console_type, 'PS4') ? 'PS4' : 'PS5' }}' === 'PS4')">
                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2 min-w-0">
                                <code class="px-2.5 py-1 text-[13px] font-semibold rounded-[6px]"
                                      style="background-color: var(--bg-surface); border: 1px solid var(--border-base); color: var(--text-secondary);">
                                    {{ $unit->code }}
                                </code>
                                <span class="text-[14px] font-medium text-muted truncate">{{ $unit->console_type }} · {{ $unit->room_category }}</span>
                            </div>

                            @if($unit->status === 'available')
                                <span class="px-3 py-1 text-[13px] font-semibold stamp-available flex-shrink-0">Tersedia</span>
                            @elseif($unit->status === 'in_use')
                                <span class="px-3 py-1 text-[13px] font-semibold stamp-busy flex-shrink-0">Sedang Main</span>
                            @else
                                <span class="px-3 py-1 text-[13px] font-semibold stamp-booked flex-shrink-0">Dibooking</span>
                            @endif
                        </div>

                        <div>
                            <h3 class="text-[20px] font-bold tracking-tight">{{ $unit->name }}</h3>
                            <p class="text-[15px] text-muted mt-1">{{ $unit->tv_spec }} · {{ $unit->controllers_count }} stik wireless original</p>
                        </div>
                    </div>

                    <div class="pt-4 border-t ledger-border flex items-center justify-between gap-3">
                        <div>
                            <span class="text-[13px] text-muted block">Tarif di tempat</span>
                            <span class="text-[19px] font-bold font-mono-num">
                                Rp{{ number_format($unit->hourly_rate, 0, ',', '.') }}<span class="text-sm font-normal text-muted">/jam</span>
                            </span>
                        </div>

                        <a href="{{ route('portal.booking', ['unit_id' => $unit->id, 'mode' => 'online_booking_onsite']) }}"
                           class="{{ $unit->status === 'available' ? 'btn-primary !py-2.5 !px-5 !text-[14.5px]' : 'btn-secondary !py-2.5 !px-5 !text-[14.5px]' }}">
                            {{ $unit->status === 'available' ? 'Booking Unit' : 'Jadwalkan' }}
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- 3. TAKE-HOME RENTAL SECTION (Editorial Product Photography + Structured Package Rows) -->
<section id="sewa-bawa-pulang" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
        <!-- Left Real Product Photo -->
        <div class="lg:col-span-5 space-y-4">
            <div class="overflow-hidden rounded-[14px] border ledger-border" style="background-color: var(--bg-subtle);">
                <img src="{{ asset('images/takehome-kit.jpg') }}"
                     alt="Paket sewa PS5 Slim bawa pulang dengan tas hardcase pelindung, dua stik DualSense, dan kabel HDMI"
                     width="1024"
                     height="768"
                     loading="lazy"
                     class="w-full aspect-[4/3] object-cover block">
            </div>

            <div class="surface-card p-6 space-y-2.5">
                <h3 class="text-[17px] font-bold">Kelengkapan setiap paket bawa pulang</h3>
                <ul class="text-[15px] text-muted space-y-2 list-disc list-inside">
                    <li>Konsol PS4 atau PS5 lengkap dalam tas travel hardcase</li>
                    <li>2 stik wireless original beserta kabel daya dan HDMI</li>
                    <li>Bebas pilih hingga 3 judul game dari katalog aktif</li>
                    <li>Wajib menitipkan jaminan KTP atau SIM asli saat pengambilan</li>
                </ul>
            </div>
        </div>

        <!-- Right Structured Package List -->
        <div class="lg:col-span-7 space-y-6">
            <div>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Sewa konsol harian dibawa pulang</h2>
                <p class="text-[16.5px] text-muted mt-2 max-w-[56ch]">
                    Cocok untuk akhir pekan atau acara keluarga di rumah. Hitungan durasi penuh 24 jam per hari tanpa biaya tersembunyi.
                </p>
            </div>

            <div class="surface-card divide-y divide-[var(--border-base)]">
                @forelse($takeHomeUnits as $th)
                    <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1.5">
                            <div class="flex items-center gap-2">
                                <code class="px-2.5 py-0.5 text-[13px] font-semibold rounded-[6px] surface-subtle text-muted">{{ $th->code }}</code>
                                <span class="text-[14px] font-semibold" style="color: var(--accent);">{{ $th->console_type }}</span>
                                @if($th->status === 'available')
                                    <span class="px-2.5 py-0.5 text-[12.5px] font-semibold stamp-available">Tersedia</span>
                                @else
                                    <span class="px-2.5 py-0.5 text-[12.5px] font-semibold stamp-booked">Terjadwal</span>
                                @endif
                            </div>
                            <h3 class="text-[19px] font-bold">{{ $th->name }}</h3>
                            <p class="text-[15px] text-muted">{{ $th->tv_spec }} · {{ $th->controllers_count }} Stik Wireless</p>
                        </div>

                        <div class="flex sm:flex-col items-center sm:items-end justify-between gap-2.5 flex-shrink-0">
                            <div class="sm:text-right">
                                <span class="text-[20px] font-bold font-mono-num block">Rp{{ number_format($th->daily_rate, 0, ',', '.') }}</span>
                                <span class="text-[13px] text-muted">per 24 jam</span>
                            </div>
                            <a href="{{ route('portal.booking', ['unit_id' => $th->id, 'mode' => 'take_home']) }}"
                               class="btn-secondary !py-2.5 !px-5 !text-[14.5px]">
                                Pilih Paket
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-sm text-muted">
                        Belum ada unit bawa pulang yang terdaftar. Tambahkan unit melalui menu Unit PS di dashboard staf.
                    </div>
                @endforelse
            </div>

            <div class="pt-1">
                <a href="{{ route('portal.booking', ['mode' => 'take_home']) }}" class="btn-primary min-h-[46px] px-6">
                    Ajukan Sewa Bawa Pulang
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 4. GAME CATALOG, F&B LOUNGE & VIP BOOTH PHOTO (Interactive Tabs + Editorial Photo, Theme-Locked) -->
<section id="katalog-game" style="background-color: var(--bg-surface); border-top: 1px solid var(--border-base);" class="py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
        <!-- Left Tabbed Catalog (Games + F&B from real database) -->
        <div class="lg:col-span-7 space-y-6" x-data="{ tab: 'games' }">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Katalog game & menu F&B booth</h2>
                    <p class="text-[16px] text-muted mt-1.5">Tersinkronisasi langsung dengan stok kasir. Pesanan F&B otomatis masuk ke struk booth.</p>
                </div>

                <div class="flex items-center gap-1.5 p-1.5 rounded-[10px] surface-subtle self-start" role="tablist" aria-label="Pilih katalog">
                    <button type="button" role="tab" :aria-selected="tab === 'games'" @click="tab = 'games'"
                            class="px-4 py-2 rounded-[8px] text-[14.5px] font-semibold transition-colors"
                            :style="tab === 'games' ? 'background-color: var(--bg-surface); color: var(--text-primary); box-shadow: var(--shadow-subtle);' : 'color: var(--text-secondary);'">
                        Game ({{ $featuredGames->count() }})
                    </button>
                    <button type="button" role="tab" :aria-selected="tab === 'fnb'" @click="tab = 'fnb'"
                            class="px-4 py-2 rounded-[8px] text-[14.5px] font-semibold transition-colors"
                            :style="tab === 'fnb' ? 'background-color: var(--bg-surface); color: var(--text-primary); box-shadow: var(--shadow-subtle);' : 'color: var(--text-secondary);'">
                        Menu F&B ({{ $fnbItems->count() }})
                    </button>
                </div>
            </div>

            <!-- Games Tab -->
            <div x-show="tab === 'games'" class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                @forelse($featuredGames as $g)
                    <div class="p-4 rounded-[12px] border ledger-border flex items-center justify-between gap-3" style="background-color: var(--bg-canvas);">
                        <div class="min-w-0">
                            <h3 class="text-[16px] font-bold truncate">{{ $g->title }}</h3>
                            <p class="text-[14px] text-muted mt-0.5">{{ $g->genre }} · {{ $g->platform }}</p>
                        </div>
                        <span class="px-3 py-1 text-[13px] font-mono-num font-semibold rounded-[6px] surface-subtle flex-shrink-0">
                            {{ $g->stock_available }} disc
                        </span>
                    </div>
                @empty
                    <p class="text-base text-muted col-span-2">Katalog game belum tersedia.</p>
                @endforelse
            </div>

            <!-- F&B Tab -->
            <div x-show="tab === 'fnb'" x-cloak class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                @forelse($fnbItems as $fnb)
                    <div class="p-4 rounded-[12px] border ledger-border flex items-center justify-between gap-3" style="background-color: var(--bg-canvas);">
                        <div class="min-w-0">
                            <h3 class="text-[16px] font-bold truncate">{{ $fnb->name }}</h3>
                            <p class="text-[14px] text-muted mt-0.5">{{ $fnb->category }} · Stok {{ $fnb->stock }}</p>
                        </div>
                        <span class="text-[15.5px] font-bold font-mono-num flex-shrink-0">
                            Rp{{ number_format($fnb->price, 0, ',', '.') }}
                        </span>
                    </div>
                @empty
                    <p class="text-base text-muted col-span-2">Menu F&B belum tersedia.</p>
                @endforelse
            </div>
        </div>

        <!-- Right VIP Room Photography + Payment & Service Summary -->
        <div class="lg:col-span-5 space-y-5">
            <div class="overflow-hidden rounded-[14px] border ledger-border" style="background-color: var(--bg-subtle);">
                <img src="{{ asset('images/booth-vip.jpg') }}"
                     alt="Suasana ruang VIP PlayStation 5 dengan sofa modular, layar OLED dinding, dan minuman kopi dingin"
                     width="1024"
                     height="768"
                     loading="lazy"
                     class="w-full aspect-[4/3] object-cover block">
            </div>

            <div class="p-6 rounded-[14px] border ledger-border space-y-3" style="background-color: var(--bg-canvas);">
                <h3 class="text-[17px] font-bold">Informasi pembayaran & meja kasir</h3>
                <div class="space-y-2.5 text-[15px] text-muted">
                    <p><strong style="color: var(--text-primary);">Metode bayar:</strong> QRIS Toko (tanpa biaya tambahan), Transfer BCA/Mandiri, atau Tunai di kasir.</p>
                    <p><strong style="color: var(--text-primary);">Pilihan billing:</strong> Paket Jam (hitung mundur otomatis) atau Open Bill (dihitung per 30 menit berjalan).</p>
                </div>
                <div class="pt-2">
                    <a href="{{ route('login') }}" class="text-[15px] font-semibold hover:underline" style="color: var(--accent);">
                        Masuk sebagai Staf atau uji Demo 4 Role RBAC
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
