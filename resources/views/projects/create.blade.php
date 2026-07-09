@extends('layouts.app')

@section('title', 'Tambah Proyek Baru')

@section('content')
<div class="py-10 bg-[#F8FAFC] min-h-screen font-inter">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {{-- Breadcrumb & Header --}}
        <div class="mb-8">
            <nav class="flex mb-4" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2 text-sm font-medium text-slate-500">
                    <li><a href="{{ route('projects.index') }}" class="hover:text-slate-700">Proyek</a></li>
                    <li>
                        <svg class="h-5 w-5 flex-shrink-0 text-slate-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                        </svg>
                    </li>
                    <li class="text-slate-900">Tambah Baru</li>
                </ol>
            </nav>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Tambah Proyek Baru</h1>
            <p class="text-slate-500 font-medium mt-1">Lengkapi informasi di bawah ini untuk menambahkan proyek aktivasi baru.</p>
        </div>

        <div class="bg-white rounded-[24px] shadow-sm border border-slate-100 overflow-hidden">
            <form action="{{ route('projects.store') }}" method="POST" class="p-8 space-y-8">
                @csrf

                {{-- Informasi Utama Section --}}
                <div class="space-y-6">
                    <div class="flex items-center gap-3 pb-2 border-b border-slate-50">
                        <div class="h-8 w-8 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h2 class="text-sm font-black text-slate-900 uppercase tracking-widest">Informasi Utama</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Nomor Proyek (IDPA) <span class="text-red-500">*</span></label>
                            <input type="text" name="project_number" required value="{{ old('project_number') }}" placeholder="Contoh: PA-2024-0001" class="block w-full px-4 py-3 bg-slate-50 border-transparent rounded-xl text-sm font-medium text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all">
                            @error('project_number') <p class="mt-1 text-xs text-red-500 font-bold">{{ $message }}</p> @enderror
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Nama Pelanggan <span class="text-red-500">*</span></label>
                            <input type="text" name="customer_name" required value="{{ old('customer_name') }}" placeholder="Masukkan nama pelanggan" class="block w-full px-4 py-3 bg-slate-50 border-transparent rounded-xl text-sm font-medium text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Produk</label>
                            <input type="text" name="product_name" value="{{ old('product_name') }}" placeholder="Jenis produk" class="block w-full px-4 py-3 bg-slate-50 border-transparent rounded-xl text-sm font-medium text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Wilayah (Region)</label>
                            <select name="region_id" class="block w-full px-4 py-3 bg-slate-50 border-transparent rounded-xl text-sm font-medium text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all cursor-pointer">
                                <option value="">— Pilih Wilayah —</option>
                                @foreach($regions as $region)
                                    <option value="{{ $region->id }}" {{ old('region_id') == $region->id ? 'selected' : '' }}>
                                        {{ $region->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Alamat Lengkap</label>
                            <textarea name="address" rows="2" placeholder="Masukkan alamat lengkap proyek" class="block w-full px-4 py-3 bg-slate-50 border-transparent rounded-xl text-sm font-medium text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all">{{ old('address') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Timeline & Target Section --}}
                <div class="space-y-6">
                    <div class="flex items-center gap-3 pb-2 border-b border-slate-50">
                        <div class="h-8 w-8 bg-emerald-50 text-emerald-600 rounded-lg flex items-center justify-center">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 00-2 2z"/></svg>
                        </div>
                        <h2 class="text-sm font-black text-slate-900 uppercase tracking-widest">Timeline & Target</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Target Aktivasi</label>
                            <input type="date" name="target_activation" value="{{ old('target_activation') }}" class="block w-full px-4 py-3 bg-slate-50 border-transparent rounded-xl text-sm font-medium text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Target RFS</label>
                            <input type="date" name="target_rfs" value="{{ old('target_rfs') }}" class="block w-full px-4 py-3 bg-slate-50 border-transparent rounded-xl text-sm font-medium text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Status Saat Ini <span class="text-red-500">*</span></label>
                            <select name="status" required class="block w-full px-4 py-3 bg-slate-50 border-transparent rounded-xl text-sm font-medium text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all cursor-pointer">
                                <option value="On Progress" {{ old('status') == 'On Progress' ? 'selected' : '' }}>On Progress</option>
                                <option value="Terkendala" {{ old('status') == 'Terkendala' ? 'selected' : '' }}>Terkendala</option>
                                <option value="Selesai" {{ old('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Jenis Mutasi</label>
                            <input type="text" name="mutation_type" value="{{ old('mutation_type') }}" placeholder="Contoh: Pasang Baru" class="block w-full px-4 py-3 bg-slate-50 border-transparent rounded-xl text-sm font-medium text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all">
                        </div>
                    </div>
                </div>

                {{-- Teknis & Koordinasi Section --}}
                <div class="space-y-6">
                    <div class="flex items-center gap-3 pb-2 border-b border-slate-50">
                        <div class="h-8 w-8 bg-amber-50 text-amber-600 rounded-lg flex items-center justify-center">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <h2 class="text-sm font-black text-slate-900 uppercase tracking-widest">Teknis & Koordinasi</h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Nama PTL</label>
                            <select name="ptl_id" class="block w-full px-4 py-3 bg-slate-50 border-transparent rounded-xl text-sm font-medium text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all cursor-pointer">
                                <option value="">— Tanpa PTL / Pilih PTL —</option>
                                @foreach($ptlUsers as $ptl)
                                    <option value="{{ $ptl->id }}" {{ old('ptl_id') == $ptl->id ? 'selected' : '' }}>
                                        {{ $ptl->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Status PA</label>
                            <select name="pa_status" class="block w-full px-4 py-3 bg-slate-50 border-transparent rounded-xl text-sm font-medium text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all cursor-pointer">
                                <option value="">— Pilih Status PA —</option>
                                <option value="AKTIVASI" {{ old('pa_status') === 'AKTIVASI' ? 'selected' : '' }}>AKTIVASI</option>
                                <option value="READY TO BILL" {{ old('pa_status') === 'READY TO BILL' ? 'selected' : '' }}>READY TO BILL</option>
                                <option value="PA CANCEL" {{ old('pa_status') === 'PA CANCEL' ? 'selected' : '' }}>PA CANCEL</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Kendala (Jika ada)</label>
                            <input type="text" name="pa_constraint" value="{{ old('pa_constraint') }}" placeholder="Sebutkan kendala jika status Terkendala" class="block w-full px-4 py-3 bg-slate-50 border-transparent rounded-xl text-sm font-medium text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Catatan Tambahan</label>
                            <textarea name="notes" rows="3" placeholder="Tambahkan catatan jika diperlukan" class="block w-full px-4 py-3 bg-slate-50 border-transparent rounded-xl text-sm font-medium text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex items-center justify-end gap-4 pt-4 border-t border-slate-50">
                    <a href="{{ route('projects.index') }}" class="px-8 py-3 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-700 hover:bg-slate-50 transition-all">
                        Batal
                    </a>
                    <button type="submit" class="px-8 py-3 bg-blue-600 text-white rounded-xl text-sm font-black uppercase tracking-widest hover:bg-blue-700 shadow-lg shadow-blue-100 transition-all">
                        Simpan Proyek
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
