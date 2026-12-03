@extends('layouts.app')

@section('title', 'Katalog Game PlayStation')
@section('header', 'Manajemen Katalog Game PS4 & PS5 (CRUD #2)')

@section('content')
<div class="space-y-6" x-data="{ showCreate: false, editGame: null }">
    <div class="surface-card rounded-[10px] p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <form action="{{ route('games.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <div>
                <label for="search_game" class="sr-only">Cari Judul Game</label>
                <input type="text" id="search_game" name="search" value="{{ request('search') }}"
                    placeholder="Cari judul game atau genre..."
                    class="w-64 px-3.5 py-2 input-ledger text-sm min-h-[42px]">
            </div>
            <div>
                <label for="filter_platform" class="sr-only">Platform</label>
                <select id="filter_platform" name="platform" class="px-3.5 py-2 input-ledger text-sm min-h-[42px]">
                    <option value="">Semua Platform</option>
                    @foreach(['PS5', 'PS4', 'PS4/PS5', 'PS3'] as $pf)
                        <option value="{{ $pf }}" {{ request('platform') === $pf ? 'selected' : '' }}>{{ $pf }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-4 py-2 rounded-[6px] btn-secondary text-sm font-bold min-h-[42px]">
                Terapkan Filter
            </button>
        </form>

        @permission('games.create')
        <button type="button" @click="showCreate = !showCreate" class="px-4 py-2.5 rounded-[6px] btn-primary text-xs font-bold min-h-[42px] self-start lg:self-auto">
            + Tambah Judul Game Baru
        </button>
        @endpermission
    </div>

    @permission('games.create')
    <div x-show="showCreate" x-cloak class="surface-card rounded-[10px] p-6">
        <h2 class="text-base font-extrabold">Tambah Game Baru ke Katalog</h2>
        <form action="{{ route('games.store') }}" method="POST" class="mt-4 space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div class="sm:col-span-2">
                    <label for="g_title" class="block text-xs font-bold mb-1">Judul Game</label>
                    <input type="text" id="g_title" name="title" required placeholder="Contoh: EA Sports FC 25"
                        class="w-full px-3.5 py-2 input-ledger text-sm">
                </div>
                <div>
                    <label for="g_platform" class="block text-xs font-bold mb-1">Platform Konsol</label>
                    <select id="g_platform" name="platform" required class="w-full px-3.5 py-2 input-ledger text-sm">
                        <option value="PS5">PS5</option>
                        <option value="PS4/PS5">PS4/PS5 (Cross-Gen)</option>
                        <option value="PS4">PS4</option>
                        <option value="PS3">PS3</option>
                    </select>
                </div>
                <div>
                    <label for="g_genre" class="block text-xs font-bold mb-1">Genre</label>
                    <input type="text" id="g_genre" name="genre" required placeholder="Sports / Action / Fighting"
                        class="w-full px-3.5 py-2 input-ledger text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-center">
                <div>
                    <label for="g_pub" class="block text-xs font-bold mb-1">Publisher</label>
                    <input type="text" id="g_pub" name="publisher" placeholder="Sony / EA / Bandai Namco"
                        class="w-full px-3.5 py-2 input-ledger text-sm">
                </div>
                <div>
                    <label for="g_year" class="block text-xs font-bold mb-1">Tahun Rilis</label>
                    <input type="number" id="g_year" name="release_year" value="2024" inputmode="numeric"
                        class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num">
                </div>
                <div>
                    <label for="g_stock" class="block text-xs font-bold mb-1">Total Stok Disc/Akun</label>
                    <input type="number" id="g_stock" name="stock_total" value="5" min="0" required inputmode="numeric"
                        class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num">
                </div>
                <div>
                    <label for="g_avail" class="block text-xs font-bold mb-1">Stok Tersedia</label>
                    <input type="number" id="g_avail" name="stock_available" value="5" min="0" required inputmode="numeric"
                        class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-center">
                <div class="sm:col-span-3">
                    <label for="g_desc" class="block text-xs font-bold mb-1">Deskripsi Singkat</label>
                    <input type="text" id="g_desc" name="description" placeholder="Keterangan mode multiplayer atau edisi game"
                        class="w-full px-3.5 py-2 input-ledger text-sm">
                </div>
                <div class="pt-4">
                    <label class="inline-flex items-center gap-2 text-xs font-bold">
                        <input type="checkbox" name="is_featured" value="1" checked>
                        <span>Tampilkan di Katalog Depan</span>
                    </label>
                </div>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" @click="showCreate = false" class="px-4 py-2 rounded-[6px] btn-secondary text-xs font-bold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-[6px] btn-primary text-xs font-bold">Simpan Game</button>
            </div>
        </form>
    </div>
    @endpermission

    <div class="surface-card rounded-[10px] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="surface-subtle border-b ledger-border text-xs font-mono-num uppercase text-muted">
                        <th class="py-3.5 px-5">Judul Game & Publisher</th>
                        <th class="py-3.5 px-4">Platform</th>
                        <th class="py-3.5 px-4">Genre</th>
                        <th class="py-3.5 px-4 text-right">Stok Tersedia</th>
                        <th class="py-3.5 px-5 text-right">Aksi CRUD</th>
                    </tr>
                </thead>
                <tbody class="divide-y ledger-border text-sm">
                    @forelse($games as $game)
                        <tr>
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold">{{ $game->title }}</span>
                                    @if($game->is_featured)
                                        <span class="px-2 py-0.5 text-[11px] font-mono-num font-bold rounded-[4px] stamp-booked">Unggulan</span>
                                    @endif
                                </div>
                                <p class="text-xs text-muted mt-0.5">{{ $game->publisher ?: 'Official Publisher' }} {{ $game->release_year ? '· ' . $game->release_year : '' }}</p>
                            </td>
                            <td class="py-4 px-4">
                                <code class="px-2 py-0.5 text-xs font-bold rounded-[4px] surface-subtle">{{ $game->platform }}</code>
                            </td>
                            <td class="py-4 px-4 text-muted text-xs">{{ $game->genre }}</td>
                            <td class="py-4 px-4 text-right font-mono-num font-bold">
                                {{ $game->stock_available }} / {{ $game->stock_total }}
                            </td>
                            <td class="py-4 px-5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    @permission('games.edit')
                                    <button type="button" @click="editGame = (editGame === {{ $game->id }} ? null : {{ $game->id }})"
                                        class="px-3 py-1.5 rounded-[6px] btn-secondary text-xs font-bold">
                                        Edit
                                    </button>
                                    @endpermission

                                    @permission('games.delete')
                                    <form action="{{ route('games.destroy', $game) }}" method="POST" onsubmit="return confirm('Hapus game {{ $game->title }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-[6px] stamp-maint text-xs font-bold">
                                            Hapus
                                        </button>
                                    </form>
                                    @endpermission
                                </div>
                            </td>
                        </tr>
                        @permission('games.edit')
                        <tr x-show="editGame === {{ $game->id }}" x-cloak class="surface-subtle">
                            <td colspan="5" class="p-5">
                                <form action="{{ route('games.update', $game) }}" method="POST" class="space-y-3">
                                    @csrf
                                    @method('PUT')
                                    <div class="grid grid-cols-1 sm:grid-cols-6 gap-3 items-end">
                                        <div class="sm:col-span-2">
                                            <label for="eg_title_{{ $game->id }}" class="block text-xs font-bold mb-1">Judul Game</label>
                                            <input type="text" id="eg_title_{{ $game->id }}" name="title" value="{{ $game->title }}" required
                                                class="w-full px-3 py-2 input-ledger text-xs">
                                        </div>
                                        <div>
                                            <label for="eg_pf_{{ $game->id }}" class="block text-xs font-bold mb-1">Platform</label>
                                            <select id="eg_pf_{{ $game->id }}" name="platform" class="w-full px-3 py-2 input-ledger text-xs">
                                                @foreach(['PS5', 'PS4/PS5', 'PS4', 'PS3'] as $p)
                                                    <option value="{{ $p }}" {{ $game->platform === $p ? 'selected' : '' }}>{{ $p }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label for="eg_genre_{{ $game->id }}" class="block text-xs font-bold mb-1">Genre</label>
                                            <input type="text" id="eg_genre_{{ $game->id }}" name="genre" value="{{ $game->genre }}" required
                                                class="w-full px-3 py-2 input-ledger text-xs">
                                        </div>
                                        <div>
                                            <label for="eg_st_{{ $game->id }}" class="block text-xs font-bold mb-1">Total Stok</label>
                                            <input type="number" id="eg_st_{{ $game->id }}" name="stock_total" value="{{ $game->stock_total }}" required
                                                class="w-full px-3 py-2 input-ledger text-xs font-mono-num">
                                        </div>
                                        <div>
                                            <label for="eg_sa_{{ $game->id }}" class="block text-xs font-bold mb-1">Tersedia</label>
                                            <input type="number" id="eg_sa_{{ $game->id }}" name="stock_available" value="{{ $game->stock_available }}" required
                                                class="w-full px-3 py-2 input-ledger text-xs font-mono-num">
                                        </div>
                                    </div>
                                    <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                                        <div class="flex items-center gap-4">
                                            <input type="text" name="publisher" value="{{ $game->publisher }}" placeholder="Publisher" aria-label="Publisher"
                                                class="px-3 py-1.5 input-ledger text-xs">
                                            <input type="number" name="release_year" value="{{ $game->release_year }}" placeholder="Tahun" aria-label="Tahun Rilis"
                                                class="w-24 px-3 py-1.5 input-ledger text-xs font-mono-num">
                                            <label class="inline-flex items-center gap-2 text-xs font-bold">
                                                <input type="checkbox" name="is_featured" value="1" {{ $game->is_featured ? 'checked' : '' }}>
                                                <span>Unggulan</span>
                                            </label>
                                        </div>
                                        <div class="flex gap-2">
                                            <button type="button" @click="editGame = null" class="px-3 py-1.5 rounded-[6px] btn-secondary text-xs font-bold">Tutup</button>
                                            <button type="submit" class="px-4 py-1.5 rounded-[6px] btn-primary text-xs font-bold">Simpan</button>
                                        </div>
                                    </div>
                                </form>
                            </td>
                        </tr>
                        @endpermission
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-muted text-sm">
                                Belum ada data game di katalog. Gunakan tombol "+ Tambah Judul Game Baru" untuk mengisi katalog.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
