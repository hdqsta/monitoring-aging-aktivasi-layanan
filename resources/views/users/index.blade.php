@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="py-12 bg-slate-50 min-h-screen"
     x-data="{
        openModal: {{ $errors->any() && !old('_method') ? 'true' : 'false' }},
        editModal: {{ $errors->any() && old('_method') === 'PUT' ? 'true' : 'false' }},
        userRole: '{{ old('role', '') }}',
        editUserRole: '{{ old('role', '') }}',
        editUser: {
            id: '{{ old('id', '') }}',
            name: '{{ old('name', '') }}',
            email: '{{ old('email', '') }}',
            role: '{{ old('role', '') }}',
            ptl_name: '{{ old('ptl_name', '') }}',
            kpnode: '{{ old('kpnode', '') }}',
            region_id: '{{ old('region_id', '') }}'
        },
        openEdit(user) {
            this.editUser = user;
            this.editUserRole = user.role;
            this.editModal = true;
        }
     }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header Section -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-slate-900">Manajemen Pengguna</h1>
                <p class="mt-1 text-slate-500">Kelola akses dan peranan pengguna dalam sistem.</p>
            </div>
            <button @click="openModal = true; userRole = ''" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
                Tambah Pengguna
            </button>
        </div>



        @if($errors->any())
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-lg shadow-sm font-semibold text-sm">
            <div class="font-bold mb-1">Terjadi kesalahan validasi:</div>
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Table Container -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50">
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest border-b border-slate-100">Nama</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest border-b border-slate-100">Email</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest border-b border-slate-100">Role</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest border-b border-slate-100">PTL</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest border-b border-slate-100">Wilayah</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest border-b border-slate-100 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($users as $user)
                        <tr class="hover:bg-slate-50/50 transition-colors duration-150">
                            <td class="px-6 py-4">
                                <span class="block text-sm font-semibold text-slate-900">{{ $user->name }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-slate-500">{{ $user->email }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $badgeClasses = [
                                        'Admin' => 'bg-purple-100 text-purple-700',
                                        'Officer' => 'bg-blue-100 text-blue-700',
                                        'PTL' => 'bg-emerald-100 text-emerald-700',
                                        'Manager' => 'bg-amber-100 text-amber-700',
                                    ][$user->role] ?? 'bg-slate-100 text-slate-700';
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badgeClasses }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-sm text-slate-600">{{ $user->ptl_name ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="text-sm font-medium text-slate-900">
                                        {{ $user->kpnode ?: ($user->region->name ?? '-') }}
                                    </span>
                                    @if(isset($ptlAnomalies[$user->id]))
                                        <div class="mt-1 flex items-center gap-1.5 text-[10px] font-bold text-amber-600 bg-amber-50 px-2 py-0.5 rounded border border-amber-100 w-fit"
                                             title="PTL ini juga ditemukan di wilayah: {{ implode(', ', $ptlAnomalies[$user->id]) }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                            </svg>
                                            ANOMALI WILAYAH
                                        </div>
                                        <span class="text-[9px] text-amber-500/70 mt-0.5 italic">Muncul di: {{ implode(', ', $ptlAnomalies[$user->id]) }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center items-center gap-2">
                                    {{-- Edit Button --}}
                                    <button type="button"
                                            @click="openEdit({
                                                id: {{ $user->id }},
                                                name: '{{ addslashes($user->name) }}',
                                                email: '{{ addslashes($user->email) }}',
                                                role: '{{ $user->role }}',
                                                ptl_name: '{{ addslashes($user->ptl_name ?? '') }}',
                                                kpnode: '{{ addslashes($user->kpnode ?? '') }}',
                                                region_id: '{{ $user->region_id ?? '' }}'
                                            })"
                                            class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors duration-200" title="Edit Pengguna">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>

                                    {{-- Delete Button --}}
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" data-confirm="Apakah Anda yakin ingin menghapus pengguna ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors duration-200" title="Hapus Pengguna">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-slate-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                    <p class="text-slate-500 font-medium">Belum ada pengguna terdaftar.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ==================== MODAL: TAMBAH PENGGUNA ==================== --}}
    <div x-show="openModal"
         class="fixed inset-0 z-50 overflow-y-auto"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         style="display: none;">

        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity"></div>
        <div class="flex items-center justify-center min-h-screen p-4">
            <div x-show="openModal"
                 @click.away="openModal = false"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md p-8 overflow-hidden border border-slate-100">

                <div class="mb-6">
                    <h3 class="text-xl font-bold text-slate-900">Tambah Pengguna Baru</h3>
                    <p class="text-sm text-slate-500 mt-1">Lengkapi informasi untuk mendaftarkan pengguna baru.</p>
                </div>

                <form action="{{ route('users.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-bold text-slate-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" id="name" required value="{{ old('name') }}"
                               class="w-full px-4 py-2 bg-slate-50 border @error('name') border-red-500 @else border-slate-200 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                               placeholder="Masukkan nama lengkap">
                        @error('name')
                            <p class="mt-1 text-xs text-red-600 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-bold text-slate-700 mb-1">Email</label>
                        <input type="email" name="email" id="email" required value="{{ old('email') }}"
                               class="w-full px-4 py-2 bg-slate-50 border @error('email') border-red-500 @else border-slate-200 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                               placeholder="nama@email.com">
                        @error('email')
                            <p class="mt-1 text-xs text-red-600 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-bold text-slate-700 mb-1">Password</label>
                        <input type="password" name="password" id="password" required
                               class="w-full px-4 py-2 bg-slate-50 border @error('password') border-red-500 @else border-slate-200 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                               placeholder="••••••••">
                        @error('password')
                            <p class="mt-1 text-xs text-red-600 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="role" class="block text-sm font-bold text-slate-700 mb-1">Peranan (Role)</label>
                        <select name="role" id="role" required x-model="userRole"
                                class="w-full px-4 py-2 bg-slate-50 border @error('role') border-red-500 @else border-slate-200 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all cursor-pointer">
                            <option value="">Pilih Role</option>
                            <option value="Admin">Admin</option>
                            <option value="Officer">Officer</option>
                            <option value="Manager">Manager</option>
                            <option value="PTL">PTL</option>
                        </select>
                        @error('role')
                            <p class="mt-1 text-xs text-red-600 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div x-show="userRole === 'Officer'"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0">
                        <label class="block text-sm font-bold text-slate-700 mb-1">Wilayah (Region)</label>
                        <select name="region_id"
                                class="w-full px-4 py-2 bg-slate-50 border @error('region_id') border-red-500 @else border-slate-200 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all cursor-pointer">
                            <option value="">- Pilih Wilayah -</option>
                            @foreach($regions as $region)
                            <option value="{{ $region->id }}" {{ old('region_id') == $region->id ? 'selected' : '' }}>{{ $region->name }}</option>
                            @endforeach
                        </select>
                        @error('region_id')
                            <p class="mt-1 text-xs text-red-600 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div x-show="userRole === 'PTL'"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0">
                        <label for="ptl_name" class="block text-sm font-bold text-slate-700 mb-1">Nama PTL</label>
                        <select name="ptl_name" id="ptl_name"
                                class="w-full px-4 py-2 bg-slate-50 border @error('ptl_name') border-red-500 @else border-slate-200 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all cursor-pointer">
                            <option value="">- Pilih Nama PTL -</option>
                            @foreach($ptlNames as $name)
                            <option value="{{ $name }}" {{ old('ptl_name') == $name ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                        @error('ptl_name')
                            <p class="mt-1 text-xs text-red-600 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div x-show="userRole === 'PTL'"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0">
                        <label for="kpnode" class="block text-sm font-bold text-slate-700 mb-1">KPNODE (Wilayah Isolasi)</label>
                        <select name="kpnode" id="kpnode"
                                class="w-full px-4 py-2 bg-slate-50 border @error('kpnode') border-red-500 @else border-slate-200 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all cursor-pointer">
                            <option value="">- Pilih KPNODE -</option>
                            @foreach($kpnodeOptions as $kpnode)
                            <option value="{{ $kpnode }}" {{ old('kpnode') == $kpnode ? 'selected' : '' }}>{{ $kpnode }}</option>
                            @endforeach
                        </select>
                        @error('kpnode')
                            <p class="mt-1 text-xs text-red-600 font-semibold">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-slate-400">Data KPNODE diambil dari kolom PIC Sub Bidang di data proyek.</p>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <button type="button" @click="openModal = false"
                                class="px-5 py-2 text-sm font-semibold text-slate-500 hover:text-slate-700 transition-colors">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-lg shadow-sm transition-all duration-200">
                            Simpan Pengguna
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ==================== MODAL: EDIT PENGGUNA ==================== --}}
    <div x-show="editModal"
         class="fixed inset-0 z-50 overflow-y-auto"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         style="display: none;">

        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity"></div>
        <div class="flex items-center justify-center min-h-screen p-4">
            <div x-show="editModal"
                 @click.away="editModal = false"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md p-8 border border-slate-100">

                <!-- Header -->
                <div class="mb-6 flex items-start justify-between">
                    <div>
                        <h3 class="text-xl font-bold text-slate-900">Edit Pengguna</h3>
                        <p class="text-sm text-slate-500 mt-1">Perbarui informasi pengguna yang dipilih.</p>
                    </div>
                    <button @click="editModal = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <form :action="`{{ url('/users') }}/${editUser.id}`" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" :value="editUser.id">

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" :value="editUser.name" required
                               class="w-full px-4 py-2 bg-slate-50 border @error('name') border-red-500 @else border-slate-200 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                               placeholder="Masukkan nama lengkap">
                        @error('name')
                            <p class="mt-1 text-xs text-red-600 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Email</label>
                        <input type="email" name="email" :value="editUser.email" required
                               class="w-full px-4 py-2 bg-slate-50 border @error('email') border-red-500 @else border-slate-200 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                               placeholder="nama@email.com">
                        @error('email')
                            <p class="mt-1 text-xs text-red-600 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">
                            Password Baru
                            <span class="text-slate-400 font-normal text-xs">(Kosongkan jika tidak ingin diubah)</span>
                        </label>
                        <input type="password" name="password"
                               class="w-full px-4 py-2 bg-slate-50 border @error('password') border-red-500 @else border-slate-200 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all"
                               placeholder="••••••••">
                        @error('password')
                            <p class="mt-1 text-xs text-red-600 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-1">Peranan (Role)</label>
                        <select name="role" x-model="editUserRole" required
                                class="w-full px-4 py-2 bg-slate-50 border @error('role') border-red-500 @else border-slate-200 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all cursor-pointer">
                            <option value="Admin">Admin</option>
                            <option value="Officer">Officer</option>
                            <option value="Manager">Manager</option>
                            <option value="PTL">PTL</option>
                        </select>
                        @error('role')
                            <p class="mt-1 text-xs text-red-600 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Officer: Region -->
                    <div x-show="editUserRole === 'Officer'"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0">
                        <label class="block text-sm font-bold text-slate-700 mb-1">Wilayah (Region)</label>
                        <select name="region_id"
                                class="w-full px-4 py-2 bg-slate-50 border @error('region_id') border-red-500 @else border-slate-200 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all cursor-pointer">
                            <option value="">- Pilih Wilayah -</option>
                            @foreach($regions as $region)
                            <option value="{{ $region->id }}" :selected="editUser.region_id == '{{ $region->id }}'">{{ $region->name }}</option>
                            @endforeach
                        </select>
                        @error('region_id')
                            <p class="mt-1 text-xs text-red-600 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- PTL: Nama PTL -->
                    <div x-show="editUserRole === 'PTL'"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0">
                        <label class="block text-sm font-bold text-slate-700 mb-1">Nama PTL</label>
                        <select name="ptl_name"
                                class="w-full px-4 py-2 bg-slate-50 border @error('ptl_name') border-red-500 @else border-slate-200 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all cursor-pointer">
                            <option value="">- Pilih Nama PTL -</option>
                            @foreach($ptlNames as $name)
                            <option value="{{ $name }}" :selected="editUser.ptl_name === '{{ addslashes($name) }}'">{{ $name }}</option>
                            @endforeach
                        </select>
                        @error('ptl_name')
                            <p class="mt-1 text-xs text-red-600 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- PTL: KPNODE -->
                    <div x-show="editUserRole === 'PTL'"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0">
                        <label class="block text-sm font-bold text-slate-700 mb-1">KPNODE (Wilayah Isolasi)</label>
                        <select name="kpnode"
                                class="w-full px-4 py-2 bg-slate-50 border @error('kpnode') border-red-500 @else border-slate-200 @enderror rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all cursor-pointer">
                            <option value="">- Pilih KPNODE -</option>
                            @foreach($kpnodeOptions as $kpnode)
                            <option value="{{ $kpnode }}" :selected="editUser.kpnode === '{{ $kpnode }}'">{{ $kpnode }}</option>
                            @endforeach
                        </select>
                        @error('kpnode')
                            <p class="mt-1 text-xs text-red-600 font-semibold">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-slate-400">Data KPNODE diambil dari kolom PIC Sub Bidang di data proyek.</p>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <button type="button" @click="editModal = false"
                                class="px-5 py-2 text-sm font-semibold text-slate-500 hover:text-slate-700 transition-colors">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-lg shadow-sm transition-all duration-200 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
