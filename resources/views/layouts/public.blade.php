<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Booking Booth PS5 & Sewa Konsol Bawa Pulang') · PS Rental Hub</title>
    <script>
        (function() {
            const saved = localStorage.getItem('ps_theme') || 'light';
            document.documentElement.setAttribute('data-theme', saved);
        })();
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root, html[data-theme="light"] {
            --bg-canvas: #f6f7f9;
            --bg-surface: #ffffff;
            --bg-subtle: #eef1f5;
            --text-primary: #0f172a;
            --text-secondary: #374151;
            --border-base: #e5e7eb;
            --border-strong: #cbd5e1;

            --accent: #0052cc;
            --accent-hover: #003d99;
            --accent-fg: #ffffff;
            --accent-soft-bg: #ebf2ff;
            --accent-soft-tx: #0043a8;
            --accent-soft-bd: #bfdbfe;

            --st-avail-bg: #ecfdf5;
            --st-avail-tx: #047857;
            --st-avail-bd: #a7f3d0;
            --st-busy-bg: #ebf2ff;
            --st-busy-tx: #0043a8;
            --st-busy-bd: #bfdbfe;
            --st-book-bg: #fef3c7;
            --st-book-tx: #92400e;
            --st-book-bd: #fde68a;
            --st-maint-bg: #fef2f2;
            --st-maint-tx: #b91c1c;
            --st-maint-bd: #fecaca;

            --shadow-subtle: 0 1px 2px rgba(17, 24, 39, 0.04);
            --shadow-lift: 0 10px 28px rgba(17, 24, 39, 0.08);
            --font-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            --font-mono: 'IBM Plex Mono', monospace;
            --ease-out: cubic-bezier(0.22, 1, 0.36, 1);
        }

        html[data-theme="dark"] {
            --bg-canvas: #0d1117;
            --bg-surface: #161b22;
            --bg-subtle: #21262d;
            --text-primary: #f8fafc;
            --text-secondary: #cbd5e1;
            --border-base: #30363d;
            --border-strong: #484f58;

            --accent: #4c9aff;
            --accent-hover: #79b8ff;
            --accent-fg: #0d1117;
            --accent-soft-bg: rgba(76, 154, 255, 0.14);
            --accent-soft-tx: #93c5fd;
            --accent-soft-bd: rgba(76, 154, 255, 0.32);

            --st-avail-bg: rgba(16, 185, 129, 0.14);
            --st-avail-tx: #6ee7b7;
            --st-avail-bd: rgba(16, 185, 129, 0.32);
            --st-busy-bg: rgba(76, 154, 255, 0.16);
            --st-busy-tx: #93c5fd;
            --st-busy-bd: rgba(76, 154, 255, 0.35);
            --st-book-bg: rgba(245, 158, 11, 0.16);
            --st-book-tx: #fcd34d;
            --st-book-bd: rgba(245, 158, 11, 0.34);
            --st-maint-bg: rgba(239, 68, 68, 0.16);
            --st-maint-tx: #fca5a5;
            --st-maint-bd: rgba(239, 68, 68, 0.34);

            --shadow-subtle: 0 1px 2px rgba(0, 0, 0, 0.25);
            --shadow-lift: 0 12px 32px rgba(0, 0, 0, 0.42);
        }

        html {
            font-size: 17px;
        }

        body {
            font-family: var(--font-sans);
            background-color: var(--bg-canvas);
            color: var(--text-primary);
            font-size: 16px;
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }

        /* Guarantee comfortable minimum legibility floor across all subpages */
        .text-xs {
            font-size: 0.86rem !important;
            line-height: 1.45 !important;
        }
        .text-sm {
            font-size: 0.96rem !important;
            line-height: 1.55 !important;
        }

        .font-mono-num, .tabular-nums, code {
            font-family: var(--font-mono);
            font-variant-numeric: tabular-nums;
        }

        /* Accessible interaction affordances (R-32, R-39) */
        a[href], button:not(:disabled), select:not(:disabled), summary, label[for],
        input[type="checkbox"]:not(:disabled), input[type="radio"]:not(:disabled), [role="button"] {
            cursor: pointer;
        }
        :disabled, [aria-disabled="true"] {
            cursor: not-allowed;
            opacity: 0.6;
        }
        :focus-visible {
            outline: 2px solid var(--accent) !important;
            outline-offset: 2px !important;
        }

        /* Shape Consistency Lock: Cards 14px, Controls 10px, Status Badges 9999px */
        .surface-card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-base);
            border-radius: 14px;
            box-shadow: var(--shadow-subtle);
        }
        .surface-subtle {
            background-color: var(--bg-subtle);
            border: 1px solid var(--border-base);
            border-radius: 10px;
        }
        .surface-accent-soft {
            background-color: var(--accent-soft-bg);
            color: var(--accent-soft-tx);
            border: 1px solid var(--accent-soft-bd);
            border-radius: 10px;
        }
        .ledger-border {
            border-color: var(--border-base);
        }
        .text-muted {
            color: var(--text-secondary);
        }

        /* Tactile Buttons (10px radius, single-line label discipline) */
        .btn-primary {
            background-color: var(--accent);
            color: var(--accent-fg);
            border: 1px solid transparent;
            border-radius: 10px;
            padding: 12px 22px;
            font-size: 15.5px;
            font-weight: 600;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: transform 150ms var(--ease-out), background-color 150ms ease, box-shadow 150ms ease;
        }
        .btn-primary:hover {
            background-color: var(--accent-hover);
        }
        .btn-secondary {
            background-color: var(--bg-surface);
            color: var(--text-primary);
            border: 1px solid var(--border-strong);
            border-radius: 10px;
            padding: 11px 20px;
            font-size: 15px;
            font-weight: 600;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: transform 150ms var(--ease-out), background-color 150ms ease, border-color 150ms ease;
        }
        .btn-secondary:hover {
            background-color: var(--bg-subtle);
        }
        .btn-press:active, .btn-primary:active, .btn-secondary:active {
            transform: scale(0.98);
        }

        .input-ledger {
            background-color: var(--bg-surface);
            color: var(--text-primary);
            border: 1px solid var(--border-strong);
            border-radius: 10px;
            transition: border-color 150ms ease, box-shadow 150ms ease;
        }
        .input-ledger:focus {
            border-color: var(--accent);
        }
        .input-ledger::placeholder {
            color: var(--text-secondary);
            opacity: 0.75;
        }

        .stamp-available {
            background-color: var(--st-avail-bg);
            color: var(--st-avail-tx);
            border: 1px solid var(--st-avail-bd);
            border-radius: 9999px;
        }
        .stamp-busy {
            background-color: var(--st-busy-bg);
            color: var(--st-busy-tx);
            border: 1px solid var(--st-busy-bd);
            border-radius: 9999px;
        }
        .stamp-booked {
            background-color: var(--st-book-bg);
            color: var(--st-book-tx);
            border: 1px solid var(--st-book-bd);
            border-radius: 9999px;
        }
        .stamp-maint {
            background-color: var(--st-maint-bg);
            color: var(--st-maint-tx);
            border: 1px solid var(--st-maint-bd);
            border-radius: 9999px;
        }
        .ticket-divider {
            border-top: 1px solid var(--border-base);
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
            .btn-press:active, .btn-primary:active, .btn-secondary:active {
                transform: none !important;
            }
        }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-full flex flex-col antialiased"
      x-data="{
          theme: localStorage.getItem('ps_theme') || 'light',
          mobileNav: false,
          toggleTheme(mode) {
              this.theme = mode || (this.theme === 'light' ? 'dark' : 'light');
              localStorage.setItem('ps_theme', this.theme);
              document.documentElement.setAttribute('data-theme', this.theme);
          }
      }">

    <!-- Clean Single-Line Sticky Header (height 68px, max-w-7xl) -->
    <header style="background-color: var(--bg-surface); border-bottom: 1px solid var(--border-base);" class="sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-[68px] flex items-center justify-between gap-6">
            <!-- Brand Monogram + Wordmark -->
            <a href="{{ route('portal.index') }}" class="inline-flex items-center gap-2.5 flex-shrink-0">
                <span class="w-8 h-8 rounded-[8px] flex items-center justify-center font-mono-num text-xs font-semibold"
                      style="background-color: var(--accent); color: var(--accent-fg);" aria-hidden="true">PS</span>
                <span class="text-[17px] font-bold tracking-tight">PS Rental Hub</span>
            </a>

            <!-- Center Desktop Links (Real destinations only) -->
            <nav class="hidden md:flex items-center gap-7 text-[15px] font-semibold" aria-label="Navigasi Utama">
                <a href="{{ route('portal.index') }}#booth-tersedia" class="text-muted hover:text-[var(--text-primary)] transition-colors">Booth & Tarif</a>
                <a href="{{ route('portal.index') }}#sewa-bawa-pulang" class="text-muted hover:text-[var(--text-primary)] transition-colors">Sewa Bawa Pulang</a>
                <a href="{{ route('portal.index') }}#katalog-game" class="text-muted hover:text-[var(--text-primary)] transition-colors">Game & F&B</a>
            </nav>

            <!-- Right Actions -->
            <div class="flex items-center gap-2.5">
                <button type="button" @click="toggleTheme()"
                        class="h-10 px-3.5 rounded-[10px] border text-[14px] font-semibold transition-colors"
                        style="border-color: var(--border-base); background-color: var(--bg-canvas); color: var(--text-secondary);"
                        :aria-label="theme === 'light' ? 'Aktifkan mode gelap' : 'Aktifkan mode terang'">
                    <span x-text="theme === 'light' ? 'Gelap' : 'Terang'">Gelap</span>
                </button>

                @auth
                    <a href="{{ route('portal.my-rentals') }}" class="hidden sm:inline-flex items-center h-10 px-3 text-[15px] font-semibold text-muted hover:text-[var(--text-primary)]">
                        Tiket Saya
                    </a>
                    @if(!auth()->user()->hasRole('pelanggan'))
                        <a href="{{ route('dashboard') }}" class="hidden sm:inline-flex btn-secondary !py-2 !px-4 !text-[14px]">
                            Meja Kasir
                        </a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="hidden sm:inline">
                        @csrf
                        <button type="submit" class="h-10 px-3 text-[14px] font-semibold text-muted hover:underline">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center h-10 px-3.5 text-[15px] font-semibold text-muted hover:text-[var(--text-primary)]">
                        Masuk
                    </a>
                @endauth

                <a href="{{ route('portal.booking') }}" class="btn-primary !py-2.5 !px-5 !text-[14.5px]">
                    Booking Booth
                </a>

                <button type="button" @click="mobileNav = !mobileNav"
                        class="md:hidden h-10 px-3 rounded-[10px] border text-[13px] font-semibold"
                        style="border-color: var(--border-strong);"
                        aria-label="Buka menu navigasi">
                    Menu
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <nav x-show="mobileNav" x-cloak class="md:hidden border-t ledger-border px-4 py-4 space-y-2"
             style="background-color: var(--bg-surface);" aria-label="Menu Mobile">
            <a href="{{ route('portal.index') }}#booth-tersedia" @click="mobileNav = false" class="block py-2.5 px-3 rounded-[8px] text-sm font-medium hover:bg-[var(--bg-subtle)]">Booth & Tarif</a>
            <a href="{{ route('portal.index') }}#sewa-bawa-pulang" @click="mobileNav = false" class="block py-2.5 px-3 rounded-[8px] text-sm font-medium hover:bg-[var(--bg-subtle)]">Sewa Bawa Pulang</a>
            <a href="{{ route('portal.index') }}#katalog-game" @click="mobileNav = false" class="block py-2.5 px-3 rounded-[8px] text-sm font-medium hover:bg-[var(--bg-subtle)]">Game & F&B</a>
            <div class="pt-2 border-t ledger-border flex flex-wrap gap-2">
                @auth
                    <a href="{{ route('portal.my-rentals') }}" class="btn-secondary !py-2 !px-3.5 !text-xs flex-1">Tiket Saya</a>
                    @if(!auth()->user()->hasRole('pelanggan'))
                        <a href="{{ route('dashboard') }}" class="btn-primary !py-2 !px-3.5 !text-xs flex-1">Meja Kasir</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn-secondary !py-2 !px-3.5 !text-xs flex-1">Masuk / Demo 4 Role</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="flex-1">
        @if(session('success') || session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-5">
            @if(session('success'))
                <div role="status" aria-live="polite" class="px-4 py-3 rounded-[10px] stamp-available text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div role="alert" class="px-4 py-3 rounded-[10px] stamp-maint text-sm font-medium">
                    {{ session('error') }}
                </div>
            @endif
        </div>
        @endif

        @yield('content')
    </main>

    <!-- Grounded Theme-Locked Footer (Respects Light/Dark Theme Lock, Real Links Only) -->
    <footer style="background-color: var(--bg-surface); border-top: 1px solid var(--border-base);" class="mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 flex flex-col md:flex-row items-start md:items-center justify-between gap-8">
            <div class="space-y-2 max-w-md">
                <div class="inline-flex items-center gap-2">
                    <span class="w-7 h-7 rounded-[7px] flex items-center justify-center font-mono-num text-[11px] font-semibold"
                          style="background-color: var(--accent); color: var(--accent-fg);" aria-hidden="true">PS</span>
                    <span class="text-base font-bold tracking-tight">PS Rental Hub</span>
                </div>
                <p class="text-[13px] text-muted">
                    Operasional booth main di tempat pukul 09.00 hingga 24.00 WIB. Penyewaan konsol harian dibawa pulang menggunakan jaminan KTP atau SIM asli.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-6 text-[13px] font-medium">
                <a href="{{ route('portal.index') }}#booth-tersedia" class="text-muted hover:text-[var(--text-primary)]">Daftar Booth</a>
                <a href="{{ route('portal.booking') }}" class="text-muted hover:text-[var(--text-primary)]">Formulir Booking</a>
                <a href="{{ route('portal.booking', ['mode' => 'take_home']) }}" class="text-muted hover:text-[var(--text-primary)]">Sewa Harian</a>
                <a href="{{ route('login') }}" class="text-muted hover:text-[var(--text-primary)]">Login Staff & Demo Role</a>
            </div>
        </div>
    </footer>
</body>
</html>
