@extends('layouts.app')

@section('title', 'Unit & Konsol PlayStation')
@section('header', 'Inventaris Unit & Konsol PlayStation (CRUD #1)')

@section('content')
<div class="space-y-6" x-data="{ showCreate: false, editUnit: null }">
    <!-- Filter & Add Button -->
    <div class="surface-card rounded-[10px] p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <form action="{{ route('consoles.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <div>
                <label for="filter_console_type" class="sr-only">Tipe Konsol</label>
                <select id="filter_console_type" name="console_type" class="px-3.5 py-2 input-ledger text-sm min-h-[42px]">
                    <option value="">Semua Konsol (PS3/PS4/PS5)</option>
                    @foreach(['PS5', 'PS4', 'PS3'] as $type)
                        <option value="{{ $type }}" {{ request('console_type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="filter_status" class="sr-only">Status Unit</label>
                <select id="filter_status" name="status" class="px-3.5 py-2 input-ledger text-sm min-h-[42px]">
                    <option value="">Semua Status</option>
                    <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Tersedia</option>
                    <option value="in_use" {{ request('status') === 'in_use' ? 'selected' : '' }}>Sedang Main</option>
                    <option value="booked" {{ request('status') === 'booked' ? 'selected' : '' }}>Dibooking</option>
                    <option value="maintenance" {{ request('status') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                </select>
            </div>
            <button type="submit" class="px-4 py-2 rounded-[6px] btn-secondary text-sm font-bold min-h-[42px]">
                Terapkan Filter
            </button>
        </form>

        @permission('consoles.create')
        <button type="button" @click="showCreate = !showCreate" class="px-4 py-2.5 rounded-[6px] btn-primary text-xs font-bold min-h-[42px] self-start lg:self-auto">
            + Tambah Unit PS Baru
        </button>
        @endpermission
    </div>

    <!-- Create Unit Form -->
    @permission('consoles.create')
    <div x-show="showCreate" x-cloak class="surface-card rounded-[10px] p-6">
        <h2 class="text-base font-extrabold">Tambah Unit / Booth PlayStation Baru</h2>
        <form action="{{ route('consoles.store') }}" method="POST" class="mt-4 space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <label for="c_code" class="block text-xs font-bold mb-1">Kode Unit</label>
                    <input type="text" id="c_code" name="code" required placeholder="BOOTH-VIP-01"
                        class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num">
                </div>
                <div>
                    <label for="c_name" class="block text-xs font-bold mb-1">Nama Unit / Ruangan</label>
                    <input type="text" id="c_name" name="name" required placeholder="Booth VIP PS5 #1"
                        class="w-full px-3.5 py-2 input-ledger text-sm">
                </div>
                <div>
                    <label for="c_type" class="block text-xs font-bold mb-1">Tipe Konsol</label>
                    <select id="c_type" name="console_type" required class="w-full px-3.5 py-2 input-ledger text-sm">
                        <option value="PS5">PlayStation 5 (PS5)</option>
                        <option value="PS4">PlayStation 4 (PS4)</option>
                        <option value="PS3">PlayStation 3 (PS3)</option>
                    </select>
                </div>
                <div>
                    <label for="c_cat" class="block text-xs font-bold mb-1">Kategori Ruangan</label>
                    <select id="c_cat" name="room_category" required class="w-full px-3.5 py-2 input-ledger text-sm">
                        <option value="Reguler">Reguler</option>
                        <option value="VIP">VIP Room</option>
                        <option value="VVIP">VVIP Private Room</option>
                        <option value="Take Home">Take Home (Bawa Pulang)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <label for="c_mode" class="block text-xs font-bold mb-1">Mode Layanan</label>
                    <select id="c_mode" name="service_mode" required class="w-full px-3.5 py-2 input-ledger text-sm">
                        <option value="onsite">Main di Tempat (On-Site)</option>
                        <option value="take_home">Sewa Bawa Pulang (Take-Home)</option>
                        <option value="both">Di Tempat & Bawa Pulang</option>
                    </select>
                </div>
                <div>
                    <label for="c_hourly" class="block text-xs font-bold mb-1">Tarif Main per Jam (Rp)</label>
                    <input type="number" id="c_hourly" name="hourly_rate" value="20000" min="0" required inputmode="numeric"
                        class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num">
                </div>
                <div>
                    <label for="c_daily" class="block text-xs font-bold mb-1">Tarif Sewa per Hari (Rp)</label>
                    <input type="number" id="c_daily" name="daily_rate" value="180000" min="0" required inputmode="numeric"
                        class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num">
                </div>
                <div>
                    <label for="c_stik" class="block text-xs font-bold mb-1">Jumlah Stik Bawaan</label>
                    <input type="number" id="c_stik" name="controllers_count" value="2" min="1" max="8" required inputmode="numeric"
                        class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="c_tv" class="block text-xs font-bold mb-1">Spesifikasi TV / Kelengkapan</label>
                    <input type="text" id="c_tv" name="tv_spec" placeholder="Contoh: Smart TV 50 Inch 4K HDR"
                        class="w-full px-3.5 py-2 input-ledger text-sm">
                </div>
                <div>
                    <label for="c_status" class="block text-xs font-bold mb-1">Status Awal</label>
                    <select id="c_status" name="status" required class="w-full px-3.5 py-2 input-ledger text-sm">
                        <option value="available">Tersedia (Available)</option>
                        <option value="maintenance">Perawatan (Maintenance)</option>
                    </select>
                </div>
                <div>
                    <label for="c_notes" class="block text-xs font-bold mb-1">Catatan</label>
                    <input type="text" id="c_notes" name="notes" placeholder="Kondisi stik & konsol"
                        class="w-full px-3.5 py-2 input-ledger text-sm">
                </div>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" @click="showCreate = false" class="px-4 py-2 rounded-[6px] btn-secondary text-xs font-bold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-[6px] btn-primary text-xs font-bold">Simpan Unit PS</button>
            </div>
        </form>
    </div>
    @endpermission

    <!-- PlayStation Units Table -->
    <div class="surface-card rounded-[10px] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="surface-subtle border-b ledger-border text-xs font-mono-num uppercase text-muted">
                        <th class="py-3.5 px-5">Kode & Nama Unit</th>
                        <th class="py-3.5 px-4">Konsol & Kategori</th>
                        <th class="py-3.5 px-4 text-right">Tarif / Jam</th>
                        <th class="py-3.5 px-4 text-right">Tarif / Hari</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi CRUD</th>
                    </tr>
                </thead>
                <tbody class="divide-y ledger-border text-sm">
                    @forelse($units as $unit)
                        @php
                            $statusMap = [
                                'available' => ['label' => 'Tersedia', 'badge' => 'stamp-available'],
                                'in_use' => ['label' => 'Sedang Main', 'badge' => 'stamp-busy'],
                                'booked' => ['label' => 'Dibooking', 'badge' => 'stamp-booked'],
                                'maintenance' => ['label' => 'Maintenance', 'badge' => 'stamp-maint'],
                            ];
                            $st = $statusMap[$unit->status] ?? $statusMap['available'];
                        @endphp
                        <tr>
                            <td class="py-4 px-5">
                                <div class="flex items-center gap-2">
                                    <code class="px-2 py-0.5 text-xs font-bold rounded-[4px] surface-subtle">{{ $unit->code }}</code>
                                    <span class="font-bold">{{ $unit->name }}</span>
                                </div>
                                <p class="text-xs text-muted mt-0.5">{{ $unit->tv_spec ?: 'Paket Konsol Lengkap' }} · {{ $unit->controllers_count }} Stik</p>
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2 py-0.5 text-xs font-mono-num font-bold rounded-[4px] surface-subtle">{{ $unit->console_type }}</span>
                                <span class="text-xs font-semibold ml-1">{{ $unit->room_category }}</span>
                                <span class="block text-xs text-muted mt-0.5">
                                    {{ $unit->service_mode === 'onsite' ? 'Main di Tempat' : ($unit->service_mode === 'take_home' ? 'Sewa Bawa Pulang' : 'Di Tempat & Bawa Pulang') }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-right font-mono-num font-bold">
                                Rp{{ number_format($unit->hourly_rate, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-4 text-right font-mono-num">
                                Rp{{ number_format($unit->daily_rate, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-1 text-xs font-mono-num font-bold rounded-[4px] {{ $st['badge'] }}">
                                    {{ $st['label'] }}
                                </span>
                            </td>
                            <td class="py-4 px-5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    @permission('consoles.edit')
                                    <button type="button" @click="editUnit = (editUnit === {{ $unit->id }} ? null : {{ $unit->id }})"
                                        class="px-3 py-1.5 rounded-[6px] btn-secondary text-xs font-bold">
                                        Edit
                                    </button>
                                    @endpermission

                                    @permission('consoles.delete')
                                    <form action="{{ route('consoles.destroy', $unit) }}" method="POST" onsubmit="return confirm('Hapus unit {{ $unit->name }}?')">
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
                        @permission('consoles.edit')
                        <tr x-show="editUnit === {{ $unit->id }}" x-cloak class="surface-subtle">
                            <td colspan="6" class="p-5">
                                <form action="{{ route('consoles.update', $unit) }}" method="POST" class="space-y-4">
                                    @csrf
                                    @method('PUT')
                                    <div class="grid grid-cols-1 sm:grid-cols-5 gap-3">
                                        <div>
                                            <label for="eu_code_{{ $unit->id }}" class="block text-xs font-bold mb-1">Kode Unit</label>
                                            <input type="text" id="eu_code_{{ $unit->id }}" name="code" value="{{ $unit->code }}" required
                                                class="w-full px-3 py-2 input-ledger text-xs font-mono-num">
                                        </div>
                                        <div>
                                            <label for="eu_name_{{ $unit->id }}" class="block text-xs font-bold mb-1">Nama Unit</label>
                                            <input type="text" id="eu_name_{{ $unit->id }}" name="name" value="{{ $unit->name }}" required
                                                class="w-full px-3 py-2 input-ledger text-xs">
                                        </div>
                                        <div>
                                            <label for="eu_type_{{ $unit->id }}" class="block text-xs font-bold mb-1">Tipe Konsol</label>
                                            <select id="eu_type_{{ $unit->id }}" name="console_type" class="w-full px-3 py-2 input-ledger text-xs">
                                                @foreach(['PS5', 'PS4', 'PS3'] as $t)
                                                    <option value="{{ $t }}" {{ $unit->console_type === $t ? 'selected' : '' }}>{{ $t }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label for="eu_cat_{{ $unit->id }}" class="block text-xs font-bold mb-1">Kategori</label>
                                            <select id="eu_cat_{{ $unit->id }}" name="room_category" class="w-full px-3 py-2 input-ledger text-xs">
                                                @foreach(['Reguler', 'VIP', 'VVIP', 'Take Home'] as $cat)
                                                    <option value="{{ $cat }}" {{ $unit->room_category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label for="eu_mode_{{ $unit->id }}" class="block text-xs font-bold mb-1">Mode Layanan</label>
                                            <select id="eu_mode_{{ $unit->id }}" name="service_mode" class="w-full px-3 py-2 input-ledger text-xs">
                                                <option value="onsite" {{ $unit->service_mode === 'onsite' ? 'selected' : '' }}>Main di Tempat</option>
                                                <option value="take_home" {{ $unit->service_mode === 'take_home' ? 'selected' : '' }}>Bawa Pulang</option>
                                                <option value="both" {{ $unit->service_mode === 'both' ? 'selected' : '' }}>Keduanya</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-6 gap-3 items-end">
                                        <div>
                                            <label for="eu_hr_{{ $unit->id }}" class="block text-xs font-bold mb-1">Tarif/Jam (Rp)</label>
                                            <input type="number" id="eu_hr_{{ $unit->id }}" name="hourly_rate" value="{{ $unit->hourly_rate }}" required
                                                class="w-full px-3 py-2 input-ledger text-xs font-mono-num">
                                        </div>
                                        <div>
                                            <label for="eu_dy_{{ $unit->id }}" class="block text-xs font-bold mb-1">Tarif/Hari (Rp)</label>
                                            <input type="number" id="eu_dy_{{ $unit->id }}" name="daily_rate" value="{{ $unit->daily_rate }}" required
                                                class="w-full px-3 py-2 input-ledger text-xs font-mono-num">
                                        </div>
                                        <div>
                                            <label for="eu_stik_{{ $unit->id }}" class="block text-xs font-bold mb-1">Jml Stik</label>
                                            <input type="number" id="eu_stik_{{ $unit->id }}" name="controllers_count" value="{{ $unit->controllers_count }}" required
                                                class="w-full px-3 py-2 input-ledger text-xs font-mono-num">
                                        </div>
                                        <div>
                                            <label for="eu_tv_{{ $unit->id }}" class="block text-xs font-bold mb-1">Spesifikasi TV</label>
                                            <input type="text" id="eu_tv_{{ $unit->id }}" name="tv_spec" value="{{ $unit->tv_spec }}"
                                                class="w-full px-3 py-2 input-ledger text-xs">
                                        </div>
                                        <div>
                                            <label for="eu_status_{{ $unit->id }}" class="block text-xs font-bold mb-1">Status Unit</label>
                                            <select id="eu_status_{{ $unit->id }}" name="status" class="w-full px-3 py-2 input-ledger text-xs">
                                                <option value="available" {{ $unit->status === 'available' ? 'selected' : '' }}>Tersedia</option>
                                                <option value="in_use" {{ $unit->status === 'in_use' ? 'selected' : '' }}>Sedang Main</option>
                                                <option value="booked" {{ $unit->status === 'booked' ? 'selected' : '' }}>Dibooking</option>
                                                <option value="maintenance" {{ $unit->status === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                            </select>
                                        </div>
                                        <div class="flex justify-end gap-2">
                                            <button type="button" @click="editUnit = null" class="px-3 py-2 rounded-[6px] btn-secondary text-xs font-bold">Tutup</button>
                                            <button type="submit" class="px-4 py-2 rounded-[6px] btn-primary text-xs font-bold">Simpan</button>
                                        </div>
                                    </div>
                                </form>
                            </td>
                        </tr>
                        @endpermission
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-muted text-sm">
                                Belum ada data unit PlayStation. Gunakan tombol "+ Tambah Unit PS Baru" untuk menambahkan inventaris pertama.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
