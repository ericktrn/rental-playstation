@extends('layouts.app')

@section('title', 'Pengelolaan RBAC & Role')
@section('header', 'Pengelolaan RBAC (Role-Based Access Control) & Matriks Hak Akses (CRUD #6)')

@section('content')
<div class="space-y-6" x-data="{ showCreateRole: false, editingRole: null }">
    <div class="surface-card rounded-[10px] p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs font-mono-num font-bold text-muted">CRUD #6 · DYNAMIC RBAC MATRIX ({{ $roles->count() }} ROLE TERDAFTAR)</p>
            <h2 class="text-lg font-extrabold mt-0.5">Kontrol Hak Akses Berbasis Peran (RBAC)</h2>
            <p class="text-xs text-muted mt-0.5">Tambah, ubah, atau hapus Role kustom serta atur matriks centang Permission per modul secara langsung.</p>
        </div>
        <button type="button" @click="showCreateRole = !showCreateRole" class="px-4 py-2.5 rounded-[6px] btn-primary text-xs font-bold min-h-[42px] self-start sm:self-auto">
            + Tambah Role Baru
        </button>
    </div>

    <div x-show="showCreateRole" x-cloak class="surface-card rounded-[10px] p-6">
        <h3 class="text-base font-extrabold">Buat Role Baru</h3>
        <form action="{{ route('rbac.roles.store') }}" method="POST" class="mt-4 space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="role_name" class="block text-xs font-bold mb-1">Nama Role</label>
                    <input type="text" id="role_name" name="name" required placeholder="Contoh: Supervisor Shift"
                        class="w-full px-3.5 py-2 input-ledger text-sm">
                </div>
                <div>
                    <label for="role_slug" class="block text-xs font-bold mb-1">Kode Slug (Opsional)</label>
                    <input type="text" id="role_slug" name="slug" placeholder="supervisor_shift"
                        class="w-full px-3.5 py-2 input-ledger text-sm font-mono-num">
                </div>
                <div>
                    <label for="role_desc" class="block text-xs font-bold mb-1">Deskripsi Tugas</label>
                    <input type="text" id="role_desc" name="description" placeholder="Ringkasan tanggung jawab role"
                        class="w-full px-3.5 py-2 input-ledger text-sm">
                </div>
            </div>

            <div>
                <p class="text-xs font-bold mb-2">Pilih Hak Akses Awal (Permissions):</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach($permissionsByModule as $module => $perms)
                        <fieldset class="p-3.5 rounded-[8px] surface-subtle">
                            <legend class="text-xs font-mono-num font-bold uppercase px-1">Modul: {{ strtoupper($module) }}</legend>
                            <div class="mt-1.5 space-y-1.5">
                                @foreach($perms as $perm)
                                    <label class="flex items-center gap-2 text-xs">
                                        <input type="checkbox" name="permissions[]" value="{{ $perm->id }}">
                                        <span>{{ $perm->name }} <code class="text-muted">({{ $perm->slug }})</code></span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" @click="showCreateRole = false" class="px-4 py-2 rounded-[6px] btn-secondary text-xs font-bold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-[6px] btn-primary text-xs font-bold">Simpan Role Baru</button>
            </div>
        </form>
    </div>

    <div class="space-y-6">
        @foreach($roles as $role)
            @php
                $assignedIds = $role->permissions->pluck('id')->all();
            @endphp
            <section class="surface-card rounded-[10px] overflow-hidden">
                <div class="p-5 surface-subtle border-b ledger-border flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-lg font-extrabold">{{ $role->name }}</h3>
                            <code class="px-2 py-0.5 text-xs font-bold rounded-[4px] surface-card">{{ $role->slug }}</code>
                            @if($role->is_system)
                                <span class="px-2 py-0.5 text-xs font-mono-num font-bold rounded-[4px] stamp-booked">Role Sistem Utama</span>
                            @else
                                <span class="px-2 py-0.5 text-xs font-mono-num font-bold rounded-[4px] surface-card">Role Kustom</span>
                            @endif
                            <span class="text-xs text-muted font-mono-num">· {{ $role->users->count() }} Pengguna · {{ count($assignedIds) }} Permission Aktif</span>
                        </div>
                        <p class="text-xs text-muted mt-1">{{ $role->description ?: 'Tidak ada deskripsi tambahan.' }}</p>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="button" @click="editingRole = (editingRole === {{ $role->id }} ? null : {{ $role->id }})"
                            class="px-3 py-1.5 rounded-[6px] btn-secondary text-xs font-bold">
                            Ubah Nama/Deskripsi
                        </button>

                        @if(!$role->is_system)
                            <form action="{{ route('rbac.roles.destroy', $role) }}" method="POST" onsubmit="return confirm('Hapus role {{ $role->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-[6px] stamp-maint text-xs font-bold">
                                    Hapus Role
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <div x-show="editingRole === {{ $role->id }}" x-cloak class="px-6 py-4 surface-subtle border-b ledger-border">
                    <form action="{{ route('rbac.roles.update', $role) }}" method="POST" class="flex flex-col sm:flex-row items-end gap-3">
                        @csrf
                        @method('PUT')
                        <div class="w-full sm:w-64">
                            <label for="edit_role_name_{{ $role->id }}" class="block text-xs font-bold mb-1">Nama Role</label>
                            <input type="text" id="edit_role_name_{{ $role->id }}" name="name" value="{{ $role->name }}" required
                                class="w-full px-3 py-2 input-ledger text-sm">
                        </div>
                        <div class="w-full flex-1">
                            <label for="edit_role_desc_{{ $role->id }}" class="block text-xs font-bold mb-1">Deskripsi</label>
                            <input type="text" id="edit_role_desc_{{ $role->id }}" name="description" value="{{ $role->description }}"
                                class="w-full px-3 py-2 input-ledger text-sm">
                        </div>
                        <button type="submit" class="px-4 py-2 rounded-[6px] btn-primary text-xs font-bold min-h-[40px]">
                            Simpan Perubahan
                        </button>
                    </form>
                </div>

                <form action="{{ route('rbac.roles.permissions.sync', $role) }}" method="POST" class="p-5 space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($permissionsByModule as $module => $perms)
                            <fieldset class="p-4 rounded-[8px] surface-subtle">
                                <legend class="text-xs font-mono-num font-bold uppercase tracking-wider px-1">
                                    Modul {{ strtoupper($module) }}
                                </legend>
                                <div class="mt-2 space-y-2">
                                    @foreach($perms as $perm)
                                        <label class="flex items-start gap-2.5 text-xs select-none">
                                            <input type="checkbox" name="permissions[]" value="{{ $perm->id }}"
                                                {{ in_array($perm->id, $assignedIds) ? 'checked' : '' }}
                                                class="mt-0.5">
                                            <span>
                                                <span class="font-bold block">{{ $perm->name }}</span>
                                                <code class="text-[11px] text-muted">{{ $perm->slug }}</code>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>
                        @endforeach
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-3 ticket-divider">
                        <span class="text-xs text-muted">Perubahan langsung diterapkan ke seluruh pengguna ber-role <strong>{{ $role->name }}</strong>.</span>
                        <button type="submit" class="px-4 py-2 rounded-[6px] btn-primary text-xs font-bold min-h-[40px]">
                            Simpan Hak Akses {{ $role->name }}
                        </button>
                    </div>
                </form>
            </section>
        @endforeach
    </div>
</div>
@endsection
