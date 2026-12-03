@extends('layouts.app')

@section('title', 'Menu Makanan & Minuman (F&B)')
@section('header', 'Manajemen Menu F&B Booth Rental (CRUD #3)')

@section('content')
<div class="space-y-6" x-data="{ showCreate: false, editFnb: null }">
    <div class="surface-card rounded-[10px] p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form action="{{ route('fnb.index') }}" method="GET" class="flex items-center gap-3">
            <label for="filter_cat_fnb" class="sr-only">Kategori Menu</label>
            <select id="filter_cat_fnb" name="category" class="px-3.5 py-2 input-ledger text-sm min-h-[42px]">
                <option value="">Semua Kategori Menu</option>
                @foreach(['Makanan', 'Minuman', 'Snack', 'Paket'] as $cat)
                    <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-[6px] btn-secondary text-sm font-bold min-h-[42px]">
                Terapkan Filter
            </button>
        </form>

        @permission('fnb.create')
        <button type="button" @click="showCreate = !showCreate" class="px-4 py-2.5 rounded-[6px] btn-primary text-xs font-bold min-h-[42px] self-start sm:self-auto">
            + Tambah Menu F&B Baru
        </button>
        @endpermission
    </div>

    @permission('fnb.create')
    <div x-show="showCreate" x-cloak class="surface-card rounded-[10px] p-6">
        <h2 class="text-base font-extrabold">Tambah Menu Makanan / Minuman</h2>
        <form action="{{ route('fnb.store') }}" method="POST" class="mt-4 space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div class="sm:col-span-2">
                    <label for="f_name" class="block text-xs font-bold mb-1">Nama Menu</label>
                    <input type="text" id="f_name" name="name" required placeholder="Contoh: Indomie Goreng Telur Kornet"
                        class="w-full px-3.5 py-2 input-ledger text-sm">
                </div>
                <div>
                    <label for="f_cat" class="block text-xs font-bold mb-1">Kategori</label>
                    <select id="f_cat" name="category" required class="w-full px-3.5 py-2 input-ledger text-sm">
                        <option value="Makanan">Makanan</option>
                        <option value="Minuman">Minuman</option>
                        <option value="Snack">Snack / Camilan</option>
                        <option value="Paket">Paket Hemat</option>
                    </select>
                </div>
                <div>
                    <label for="f_price" class="block text-xs font-bold mb-1">Harga Satuan (Rp)</label>
                    <input type="number" id="f_price" name="price" value="15000" min="0" required inputmode="numeric"
                        class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-center">
                <div>
                    <label for="f_stock" class="block text-xs font-bold mb-1">Stok Porsi / Pcs</label>
                    <input type="number" id="f_stock" name="stock" value="30" min="0" required inputmode="numeric"
                        class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num">
                </div>
                <div class="sm:col-span-2">
                    <label for="f_desc" class="block text-xs font-bold mb-1">Keterangan</label>
                    <input type="text" id="f_desc" name="description" placeholder="Dapat dipesan langsung ke booth"
                        class="w-full px-3.5 py-2 input-ledger text-sm">
                </div>
                <div class="pt-4">
                    <label class="inline-flex items-center gap-2 text-xs font-bold">
                        <input type="checkbox" name="is_available" value="1" checked>
                        <span>Tersedia Dipesan</span>
                    </label>
                </div>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" @click="showCreate = false" class="px-4 py-2 rounded-[6px] btn-secondary text-xs font-bold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-[6px] btn-primary text-xs font-bold">Simpan Menu F&B</button>
            </div>
        </form>
    </div>
    @endpermission

    <div class="surface-card rounded-[10px] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="surface-subtle border-b ledger-border text-xs font-mono-num uppercase text-muted">
                        <th class="py-3.5 px-5">Nama Menu</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4 text-right">Harga</th>
                        <th class="py-3.5 px-4 text-right">Stok</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi CRUD</th>
                    </tr>
                </thead>
                <tbody class="divide-y ledger-border text-sm">
                    @forelse($fnbItems as $item)
                        <tr>
                            <td class="py-4 px-5">
                                <p class="font-bold">{{ $item->name }}</p>
                                @if($item->description)
                                    <p class="text-xs text-muted">{{ $item->description }}</p>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2 py-0.5 text-xs font-semibold rounded-[4px] surface-subtle">{{ $item->category }}</span>
                            </td>
                            <td class="py-4 px-4 text-right font-mono-num font-bold">
                                Rp{{ number_format($item->price, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-4 text-right font-mono-num font-bold">
                                {{ $item->stock }}
                            </td>
                            <td class="py-4 px-4">
                                @if($item->is_available && $item->stock > 0)
                                    <span class="px-2.5 py-1 text-xs font-mono-num font-bold rounded-[4px] stamp-available">Siap Pesan</span>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-mono-num font-bold rounded-[4px] stamp-maint">Habis</span>
                                @endif
                            </td>
                            <td class="py-4 px-5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    @permission('fnb.edit')
                                    <button type="button" @click="editFnb = (editFnb === {{ $item->id }} ? null : {{ $item->id }})"
                                        class="px-3 py-1.5 rounded-[6px] btn-secondary text-xs font-bold">
                                        Edit
                                    </button>
                                    @endpermission

                                    @permission('fnb.delete')
                                    <form action="{{ route('fnb.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus menu {{ $item->name }}?')">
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
                        @permission('fnb.edit')
                        <tr x-show="editFnb === {{ $item->id }}" x-cloak class="surface-subtle">
                            <td colspan="6" class="p-5">
                                <form action="{{ route('fnb.update', $item) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-6 gap-3 items-end">
                                    @csrf
                                    @method('PUT')
                                    <div class="sm:col-span-2">
                                        <label for="ef_name_{{ $item->id }}" class="block text-xs font-bold mb-1">Nama Menu</label>
                                        <input type="text" id="ef_name_{{ $item->id }}" name="name" value="{{ $item->name }}" required
                                            class="w-full px-3 py-2 input-ledger text-xs">
                                    </div>
                                    <div>
                                        <label for="ef_cat_{{ $item->id }}" class="block text-xs font-bold mb-1">Kategori</label>
                                        <select id="ef_cat_{{ $item->id }}" name="category" class="w-full px-3 py-2 input-ledger text-xs">
                                            @foreach(['Makanan', 'Minuman', 'Snack', 'Paket'] as $c)
                                                <option value="{{ $c }}" {{ $item->category === $c ? 'selected' : '' }}>{{ $c }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label for="ef_price_{{ $item->id }}" class="block text-xs font-bold mb-1">Harga (Rp)</label>
                                        <input type="number" id="ef_price_{{ $item->id }}" name="price" value="{{ $item->price }}" required
                                            class="w-full px-3 py-2 input-ledger text-xs font-mono-num">
                                    </div>
                                    <div>
                                        <label for="ef_stock_{{ $item->id }}" class="block text-xs font-bold mb-1">Stok</label>
                                        <input type="number" id="ef_stock_{{ $item->id }}" name="stock" value="{{ $item->stock }}" required
                                            class="w-full px-3 py-2 input-ledger text-xs font-mono-num">
                                    </div>
                                    <div class="flex justify-end gap-2">
                                        <input type="hidden" name="is_available" value="1">
                                        <button type="button" @click="editFnb = null" class="px-3 py-2 rounded-[6px] btn-secondary text-xs font-bold">Tutup</button>
                                        <button type="submit" class="px-4 py-2 rounded-[6px] btn-primary text-xs font-bold">Simpan</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                        @endpermission
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-muted text-sm">
                                Belum ada menu F&B terdaftar. Gunakan tombol "+ Tambah Menu F&B Baru" untuk menambahkan menu pertama.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
