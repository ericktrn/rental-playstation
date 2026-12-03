@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('header', 'Manajemen Pengguna & Penugasan Role (CRUD #5)')

@section('content')
<div class="space-y-6" x-data="{ showCreateModal: false, editUser: null }">
    <div class="surface-card rounded-[10px] p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <form action="{{ route('users.index') }}" method="GET" class="flex flex-wrap items-center gap-3 flex-1">
            <div class="w-full sm:w-64">
                <label for="search_user" class="sr-only">Cari Pengguna</label>
                <input type="text" id="search_user" name="search" value="{{ request('search') }}"
                    placeholder="Cari nama, email, atau nomor HP..."
                    class="w-full px-3.5 py-2 input-ledger text-sm min-h-[42px]">
            </div>
            <div class="w-full sm:w-48">
                <label for="filter_role" class="sr-only">Filter Role</label>
                <select id="filter_role" name="role_id" class="w-full px-3.5 py-2 input-ledger text-sm min-h-[42px]">
                    <option value="">Semua Role ({{ $users->count() }})</option>
                    @foreach($roles as $r)
                        <option value="{{ $r->id }}" {{ (string) request('role_id') === (string) $r->id ? 'selected' : '' }}>
                            {{ $r->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-4 py-2 rounded-[6px] btn-secondary text-sm font-bold min-h-[42px]">
                Terapkan Filter
            </button>
        </form>

        @permission('users.create')
        <button type="button" @click="showCreateModal = !showCreateModal" class="px-4 py-2.5 rounded-[6px] btn-primary text-xs font-bold min-h-[42px] self-start lg:self-auto">
            + Tambah Pengguna Baru
        </button>
        @endpermission
    </div>

    @permission('users.create')
    <div x-show="showCreateModal" x-cloak class="surface-card rounded-[10px] p-6">
        <h2 class="text-base font-extrabold">Tambah Akun Pengguna Baru</h2>
        <form action="{{ route('users.store') }}" method="POST" class="mt-4 space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="new_user_name" class="block text-xs font-bold mb-1">Nama Lengkap</label>
                    <input type="text" id="new_user_name" name="name" required placeholder="Nama pengguna"
                        class="w-full px-3.5 py-2 input-ledger text-sm">
                </div>
                <div>
                    <label for="new_user_email" class="block text-xs font-bold mb-1">Alamat Email</label>
                    <input type="email" id="new_user_email" name="email" required placeholder="nama@rentalps.test"
                        class="w-full px-3.5 py-2 input-ledger text-sm">
                </div>
                <div>
                    <label for="new_user_role" class="block text-xs font-bold mb-1">Role RBAC</label>
                    <select id="new_user_role" name="role_id" required class="w-full px-3.5 py-2 input-ledger text-sm">
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->name }} ({{ $role->slug }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="new_user_phone" class="block text-xs font-bold mb-1">Nomor WhatsApp / Telepon</label>
                    <input type="tel" id="new_user_phone" name="phone" inputmode="tel" placeholder="081234567890"
                        class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num">
                </div>
                <div>
                    <label for="new_user_nik" class="block text-xs font-bold mb-1">NIK KTP (Opsional)</label>
                    <input type="text" id="new_user_nik" name="identity_number" inputmode="numeric" placeholder="16 digit NIK"
                        class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num">
                </div>
                <div>
                    <label for="new_user_password" class="block text-xs font-bold mb-1">Kata Sandi</label>
                    <input type="password" id="new_user_password" name="password" required placeholder="Minimal 6 karakter"
                        class="w-full px-3.5 py-2 input-ledger text-sm">
                </div>
            </div>

            <div>
                <label for="new_user_address" class="block text-xs font-bold mb-1">Alamat</label>
                <input type="text" id="new_user_address" name="address" placeholder="Alamat tempat tinggal"
                    class="w-full px-3.5 py-2 input-ledger text-sm">
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" @click="showCreateModal = false" class="px-4 py-2 rounded-[6px] btn-secondary text-xs font-bold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-[6px] btn-primary text-xs font-bold">Simpan Pengguna</button>
            </div>
        </form>
    </div>
    @endpermission

    <div class="surface-card rounded-[10px] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="surface-subtle border-b ledger-border text-xs font-mono-num uppercase text-muted">
                        <th class="py-3.5 px-5">Nama & Email</th>
                        <th class="py-3.5 px-4">Role RBAC</th>
                        <th class="py-3.5 px-4">Kontak & Identitas</th>
                        <th class="py-3.5 px-5 text-right">Aksi CRUD</th>
                    </tr>
                </thead>
                <tbody class="divide-y ledger-border text-sm">
                    @forelse($users as $u)
                        <tr>
                            <td class="py-4 px-5">
                                <p class="font-bold">{{ $u->name }}</p>
                                <p class="text-xs text-muted font-mono-num">{{ $u->email }}</p>
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-1 text-xs font-mono-num font-bold rounded-[4px] surface-subtle">
                                    {{ $u->role?->name ?? 'Tanpa Role' }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-xs">
                                <p class="font-mono-num">{{ $u->phone ?: '-' }}</p>
                                @if($u->identity_number)
                                    <p class="text-muted font-mono-num">NIK: {{ $u->identity_number }}</p>
                                @endif
                            </td>
                            <td class="py-4 px-5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    @permission('users.edit')
                                    <button type="button" @click="editUser = (editUser === {{ $u->id }} ? null : {{ $u->id }})"
                                        class="px-3 py-1.5 rounded-[6px] btn-secondary text-xs font-bold">
                                        Edit / Role
                                    </button>
                                    @endpermission

                                    @permission('users.delete')
                                    @if(auth()->id() !== $u->id)
                                        <form action="{{ route('users.destroy', $u) }}" method="POST" onsubmit="return confirm('Hapus pengguna {{ $u->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 rounded-[6px] stamp-maint text-xs font-bold">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                    @endpermission
                                </div>
                            </td>
                        </tr>
                        @permission('users.edit')
                        <tr x-show="editUser === {{ $u->id }}" x-cloak class="surface-subtle">
                            <td colspan="4" class="p-5">
                                <form action="{{ route('users.update', $u) }}" method="POST" class="space-y-4">
                                    @csrf
                                    @method('PUT')
                                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                                        <div>
                                            <label for="edit_u_name_{{ $u->id }}" class="block text-xs font-bold mb-1">Nama</label>
                                            <input type="text" id="edit_u_name_{{ $u->id }}" name="name" value="{{ $u->name }}" required
                                                class="w-full px-3 py-2 input-ledger text-xs">
                                        </div>
                                        <div>
                                            <label for="edit_u_email_{{ $u->id }}" class="block text-xs font-bold mb-1">Email</label>
                                            <input type="email" id="edit_u_email_{{ $u->id }}" name="email" value="{{ $u->email }}" required
                                                class="w-full px-3 py-2 input-ledger text-xs">
                                        </div>
                                        <div>
                                            <label for="edit_u_role_{{ $u->id }}" class="block text-xs font-bold mb-1">Role RBAC</label>
                                            <select id="edit_u_role_{{ $u->id }}" name="role_id" required
                                                class="w-full px-3 py-2 input-ledger text-xs">
                                                @foreach($roles as $role)
                                                    <option value="{{ $role->id }}" {{ $u->role_id === $role->id ? 'selected' : '' }}>
                                                        {{ $role->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label for="edit_u_phone_{{ $u->id }}" class="block text-xs font-bold mb-1">No. HP</label>
                                            <input type="tel" id="edit_u_phone_{{ $u->id }}" name="phone" value="{{ $u->phone }}"
                                                class="w-full px-3 py-2 input-ledger text-xs font-mono-num">
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                                        <div>
                                            <label for="edit_u_nik_{{ $u->id }}" class="block text-xs font-bold mb-1">NIK KTP</label>
                                            <input type="text" id="edit_u_nik_{{ $u->id }}" name="identity_number" value="{{ $u->identity_number }}"
                                                class="w-full px-3 py-2 input-ledger text-xs font-mono-num">
                                        </div>
                                        <div>
                                            <label for="edit_u_pass_{{ $u->id }}" class="block text-xs font-bold mb-1">Password Baru (Kosongkan jika tetap)</label>
                                            <input type="password" id="edit_u_pass_{{ $u->id }}" name="password" placeholder="Opsional"
                                                class="w-full px-3 py-2 input-ledger text-xs">
                                        </div>
                                        <div class="flex justify-end gap-2">
                                            <button type="button" @click="editUser = null" class="px-3.5 py-2 rounded-[6px] btn-secondary text-xs font-bold">Tutup</button>
                                            <button type="submit" class="px-4 py-2 rounded-[6px] btn-primary text-xs font-bold">Simpan Perubahan</button>
                                        </div>
                                    </div>
                                </form>
                            </td>
                        </tr>
                        @endpermission
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-muted text-sm">
                                Belum ada pengguna yang sesuai kriteria pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
