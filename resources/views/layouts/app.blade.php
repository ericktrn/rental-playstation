<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Meja Operasional Kasir & RBAC') · PS Rental Hub</title>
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
        }

        html {
            font-size: 16.5px;
        }

        body {
            font-family: var(--font-sans);
            background-color: var(--bg-canvas);
            color: var(--text-primary);
            font-size: 15.5px;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        .text-xs {
            font-size: 0.85rem !important;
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
        .ledger-border {
            border-color: var(--border-base);
        }
        .text-muted {
            color: var(--text-secondary);
        }

        .btn-primary {
            background-color: var(--accent);
            color: var(--accent-fg);
            border: 1px solid transparent;
            border-radius: 10px;
            padding: 10px 18px;
            font-size: 14.5px;
            font-weight: 600;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: transform 150ms var(--ease-out), background-color 150ms ease;
        }
        .btn-primary:hover {
            background-color: var(--accent-hover);
        }
        .btn-secondary {
            background-color: var(--bg-surface);
            color: var(--text-primary);
            border: 1px solid var(--border-strong);
            border-radius: 10px;
            padding: 9px 16px;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: transform 150ms var(--ease-out), background-color 150ms ease;
        }
        .btn-secondary:hover {
            background-color: var(--bg-subtle);
        }
        .btn-press:active, .btn-primary:active, .btn-secondary:active {
            transform: scale(0.98);
        }

        .nav-tab {
            padding: 9px 13px;
            border-radius: 8px;
            font-size: 14.5px;
            font-weight: 600;
            white-space: nowrap;
            color: var(--text-secondary);
            transition: background-color 150ms ease, color 150ms ease;
        }
        .nav-tab:hover {
            background-color: var(--bg-subtle);
            color: var(--text-primary);
        }
        .nav-tab-active {
            background-color: var(--accent-soft-bg);
            color: var(--accent-soft-tx);
        }

        .input-ledger {
            background-color: var(--bg-surface);
            color: var(--text-primary);
            border: 1px solid var(--border-strong);
            border-radius: 10px;
        }
        .input-ledger:focus {
            border-color: var(--accent);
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
          mobileMenuOpen: false,
          toggleTheme() {
              this.theme = this.theme === 'light' ? 'dark' : 'light';
              localStorage.setItem('ps_theme', this.theme);
              document.documentElement.setAttribute('data-theme', this.theme);
          }
      }">

    <!-- Compact Role Simulation Utility Strip -->
    <div style="background-color: var(--bg-subtle); border-bottom: 1px solid var(--border-base);" class="px-4 sm:px-8 py-2">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2 text-[13.5px]">
            <div class="flex flex-wrap items-center gap-2" data-ryux-ignore>
                <span class="text-muted font-semibold mr-1">Uji Role RBAC:</span>
                @foreach(['super_admin' => 'Super Admin', 'kasir' => 'Kasir', 'teknisi' => 'Teknisi', 'pelanggan' => 'Pelanggan'] as $slug => $label)
                    <form action="{{ route('login.demo', $slug) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                                class="px-3 py-1.5 rounded-[8px] text-[13px] font-semibold transition-colors"
                                style="{{ auth()->user()?->role?->slug === $slug
                                    ? 'background-color: var(--accent); color: var(--accent-fg);'
                                    : 'background-color: var(--bg-surface); color: var(--text-secondary); border: 1px solid var(--border-base);' }}">
                            {{ $label }}
                        </button>
                    </form>
                @endforeach
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <span class="text-muted hidden sm:inline">
                        <strong style="color: var(--text-primary);">{{ auth()->user()->name }}</strong> · {{ auth()->user()->role?->name ?? 'Staff' }}
                    </span>
                @endauth
                <button type="button" @click="toggleTheme()" class="text-muted hover:text-[var(--text-primary)] font-semibold">
                    <span x-text="theme === 'light' ? 'Mode Gelap' : 'Mode Terang'">Mode Gelap</span>
                </button>
                <a href="{{ route('portal.index') }}" class="text-muted hover:text-[var(--text-primary)] font-semibold">Portal Pelanggan</a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="font-semibold hover:underline" style="color: var(--st-maint-tx);">Keluar</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Primary Workspace Navigation Bar (Single Line, Clean Active Tabs) -->
    <header style="background-color: var(--bg-surface); border-bottom: 1px solid var(--border-base);" class="sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2.5 flex-shrink-0">
                <span class="w-8 h-8 rounded-[8px] flex items-center justify-center font-mono-num text-xs font-semibold"
                      style="background-color: var(--accent); color: var(--accent-fg);" aria-hidden="true">PS</span>
                <span class="text-[16px] font-bold tracking-tight">PS Rental Hub</span>
            </a>

            <nav class="hidden lg:flex items-center gap-1" aria-label="Menu Modul Operasional">
                <a href="{{ route('dashboard') }}" class="nav-tab {{ request()->routeIs('dashboard') ? 'nav-tab-active' : '' }}">
                    Papan Booth
                </a>

                @permission('rentals.view')
                <a href="{{ route('rentals.index') }}" class="nav-tab {{ request()->routeIs('rentals.*') ? 'nav-tab-active' : '' }}">
                    Transaksi & Booking
                </a>
                @endpermission

                @permission('consoles.view')
                <a href="{{ route('consoles.index') }}" class="nav-tab {{ request()->routeIs('consoles.*') ? 'nav-tab-active' : '' }}">
                    Unit PS
                </a>
                @endpermission

                @permission('games.view')
                <a href="{{ route('games.index') }}" class="nav-tab {{ request()->routeIs('games.*') ? 'nav-tab-active' : '' }}">
                    Katalog Game
                </a>
                @endpermission

                @permission('fnb.view')
                <a href="{{ route('fnb.index') }}" class="nav-tab {{ request()->routeIs('fnb.*') ? 'nav-tab-active' : '' }}">
                    Menu F&B
                </a>
                @endpermission

                @permission('users.view')
                <a href="{{ route('users.index') }}" class="nav-tab {{ request()->routeIs('users.*') ? 'nav-tab-active' : '' }}">
                    Pengguna
                </a>
                @endpermission

                @permission('rbac.manage')
                <a href="{{ route('rbac.index') }}" class="nav-tab {{ request()->routeIs('rbac.*') ? 'nav-tab-active' : '' }}">
                    Role & RBAC
                </a>
                @endpermission
            </nav>

            <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden btn-secondary !py-2 !px-3.5" aria-label="Buka menu modul">
                Menu
            </button>
        </div>

        <!-- Mobile Module Drawer -->
        <nav x-show="mobileMenuOpen" x-cloak class="lg:hidden px-4 py-3 border-t ledger-border grid grid-cols-2 gap-1.5"
             style="background-color: var(--bg-surface);" aria-label="Menu Modul Mobile">
            <a href="{{ route('dashboard') }}" class="nav-tab {{ request()->routeIs('dashboard') ? 'nav-tab-active' : '' }}">Papan Booth</a>
            @permission('rentals.view')
            <a href="{{ route('rentals.index') }}" class="nav-tab {{ request()->routeIs('rentals.*') ? 'nav-tab-active' : '' }}">Transaksi & Booking</a>
            @endpermission
            @permission('consoles.view')
            <a href="{{ route('consoles.index') }}" class="nav-tab {{ request()->routeIs('consoles.*') ? 'nav-tab-active' : '' }}">Unit PS</a>
            @endpermission
            @permission('games.view')
            <a href="{{ route('games.index') }}" class="nav-tab {{ request()->routeIs('games.*') ? 'nav-tab-active' : '' }}">Katalog Game</a>
            @endpermission
            @permission('fnb.view')
            <a href="{{ route('fnb.index') }}" class="nav-tab {{ request()->routeIs('fnb.*') ? 'nav-tab-active' : '' }}">Menu F&B</a>
            @endpermission
            @permission('users.view')
            <a href="{{ route('users.index') }}" class="nav-tab {{ request()->routeIs('users.*') ? 'nav-tab-active' : '' }}">Pengguna</a>
            @endpermission
            @permission('rbac.manage')
            <a href="{{ route('rbac.index') }}" class="nav-tab {{ request()->routeIs('rbac.*') ? 'nav-tab-active' : '' }}">Role & RBAC</a>
            @endpermission
        </nav>
    </header>

    <!-- Workspace Main Container -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-8 py-7 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b ledger-border">
            <h1 class="text-3xl sm:text-[34px] font-extrabold tracking-tight">@yield('header', 'Papan Monitor Booth & Billing')</h1>
            <span class="font-mono-num text-[14px] text-muted font-medium">{{ now()->translatedFormat('l, d F Y · H.i') }} WIB</span>
        </div>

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

        @if($errors->any())
            <div role="alert" class="px-4 py-3.5 rounded-[10px] stamp-maint space-y-1">
                <p class="text-sm font-semibold">Periksa kembali isian formulir:</p>
                <ul class="list-disc list-inside text-xs space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
