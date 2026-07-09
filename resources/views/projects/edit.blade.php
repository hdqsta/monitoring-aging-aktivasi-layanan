@extends('layouts.app')

@section('title', 'Edit Proyek — ' . $project->project_number)

@section('content')
<div class="py-10 bg-[#F8FAFC] min-h-screen font-inter">
    <div class="max-w-4xl mx-auto px-6 sm:px-8 lg:px-12">

        {{-- Breadcrumb & Header --}}
        <div class="mb-8">
            <nav class="flex mb-3" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2 text-sm font-medium text-slate-500">
                    <li><a href="{{ route('projects.index') }}" class="hover:text-slate-700">Proyek</a></li>
                    <li><svg class="h-4 w-4 flex-shrink-0 text-slate-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd"/></svg></li>
                    <li><a href="{{ route('projects.show', $project) }}" class="hover:text-slate-700 font-mono text-xs">{{ $project->project_number }}</a></li>
                    <li><svg class="h-4 w-4 flex-shrink-0 text-slate-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd"/></svg></li>
                    <li class="text-slate-900 font-semibold">Edit</li>
                </ol>
            </nav>
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Edit Proyek</h1>
                    <p class="text-slate-500 mt-1 text-sm font-medium font-mono">{{ $project->project_number }}</p>
                </div>
                <a href="{{ route('projects.show', $project) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali
                </a>
            </div>
        </div>

        <form action="{{ route('projects.update', $project) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Validation Errors --}}
            @if ($errors->any())
            <div class="mb-6 flex items-start gap-3 px-5 py-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                <svg class="w-5 h-5 text-red-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <ul class="space-y-1 font-medium">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="space-y-6">

                {{-- ── CARD 1: Identitas Proyek ── --}}
                <div class="bg-white rounded-[16px] shadow-sm border border-slate-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">Identitas Proyek</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Data dasar proyek pelanggan</p>
                        </div>
                    </div>
                    <div class="p-8 grid grid-cols-1 sm:grid-cols-2 gap-6">
                        {{-- No Proyek (read-only) --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">No. Proyek</label>
                            <div class="flex items-center gap-2 px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl">
                                <span class="text-xs font-black text-slate-400 uppercase tracking-widest">ID</span>
                                <span class="text-sm font-mono font-semibold text-slate-700">{{ $project->project_number }}</span>
                            </div>
                            <input type="hidden" name="project_number" value="{{ $project->project_number }}">
                        </div>

                        {{-- Tanggal Dibuat (read-only) --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Tanggal Dibuat</label>
                            <div class="flex items-center gap-2 px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl">
                                <span class="text-xs font-black text-slate-400 uppercase tracking-widest">TGL</span>
                                <span class="text-sm font-semibold text-slate-700">{{ $project->created_on?->format('d M Y') ?? '-' }}</span>
                            </div>
                        </div>

                        {{-- Nama Pelanggan --}}
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Nama Pelanggan <span class="text-red-400">*</span></label>
                            <input type="text" name="customer_name" value="{{ old('customer_name', $project->customer_name) }}" required
                                   class="block w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-900 placeholder-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white">
                        </div>

                        {{-- Produk --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Produk / Layanan</label>
                            <input type="text" name="product_name" value="{{ old('product_name', $project->product_name) }}"
                                   class="block w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white">
                        </div>

                        {{-- Jenis Mutasi --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Jenis Mutasi</label>
                            <input type="text" name="mutation_type" value="{{ old('mutation_type', $project->mutation_type) }}"
                                   class="block w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white">
                        </div>

                        {{-- Alamat --}}
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Alamat</label>
                            <input type="text" name="address" value="{{ old('address', $project->address) }}"
                                   class="block w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white">
                        </div>

                        {{-- Wilayah --}}
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Wilayah (Region)</label>
                            <select name="region_id"
                                    class="block w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white">
                                <option value="">— Pilih Wilayah —</option>
                                @foreach(\App\Models\Region::orderBy('name')->get() as $region)
                                    <option value="{{ $region->id }}" {{ $project->region_id == $region->id ? 'selected' : '' }}>
                                        {{ $region->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                {{-- ── CARD 2: Status & PTL ── --}}
                <div class="bg-white rounded-[16px] shadow-sm border border-slate-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">Status & Tim Pelaksana</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Status proyek, PA, dan data PTL</p>
                        </div>
                    </div>
                    <div class="p-8 grid grid-cols-1 sm:grid-cols-2 gap-6">
                        {{-- Status --}}
                        <div x-data="{
                            open: false,
                            selected: '{{ old('status', $project->status) }}',
                            selectOption(value) {
                                this.selected = value;
                                this.open = false;
                            }
                        }" @click.outside="open = false" class="relative">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Status Proyek <span class="text-red-400">*</span></label>
                            
                            <button type="button" @click="open = !open"
                                    class="w-full flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-left transition hover:bg-slate-50">
                                <span class="inline-flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full" :class="{
                                        'bg-yellow-500': selected === 'On Progress',
                                        'bg-red-500': selected === 'Terkendala',
                                        'bg-green-500': selected === 'Selesai'
                                    }"></span>
                                    <span x-text="selected"></span>
                                </span>
                                <svg class="h-5 w-5 text-slate-400 transform transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <div x-show="open" 
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute left-0 z-30 mt-2 w-full rounded-xl bg-white shadow-lg border border-slate-100 py-1.5 focus:outline-none" style="display: none;">
                                
                                <button type="button" @click="selectOption('On Progress')"
                                        class="w-full flex items-center px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition text-left font-semibold">
                                    <span class="mr-2.5 inline-block w-2.5 h-2.5 rounded-full bg-yellow-500"></span>
                                    On Progress
                                    <span x-show="selected === 'On Progress'" class="ml-auto text-blue-600">✓</span>
                                </button>
                                
                                <button type="button" @click="selectOption('Terkendala')"
                                        class="w-full flex items-center px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition text-left font-semibold">
                                    <span class="mr-2.5 inline-block w-2.5 h-2.5 rounded-full bg-red-500"></span>
                                    Terkendala
                                    <span x-show="selected === 'Terkendala'" class="ml-auto text-blue-600">✓</span>
                                </button>
                                
                                <button type="button" @click="selectOption('Selesai')"
                                        class="w-full flex items-center px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition text-left font-semibold">
                                    <span class="mr-2.5 inline-block w-2.5 h-2.5 rounded-full bg-green-500"></span>
                                    Selesai
                                    <span x-show="selected === 'Selesai'" class="ml-auto text-blue-600">✓</span>
                                </button>
                            </div>

                            <input type="hidden" name="status" :value="selected">
                        </div>

                        {{-- Status PA --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Status PA</label>
                            <select name="pa_status"
                                    class="block w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white">
                                <option value="">— Pilih Status PA —</option>
                                <option value="AKTIVASI" {{ old('pa_status', $project->pa_status) === 'AKTIVASI' ? 'selected' : '' }}>AKTIVASI</option>
                                <option value="READY TO BILL" {{ old('pa_status', $project->pa_status) === 'READY TO BILL' ? 'selected' : '' }}>READY TO BILL</option>
                                <option value="PA CANCEL" {{ old('pa_status', $project->pa_status) === 'PA CANCEL' ? 'selected' : '' }}>PA CANCEL</option>
                            </select>
                        </div>

                        {{-- Nama PTL (Read-Only Log) --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5 font-inter">Nama PTL</label>
                            <div class="flex items-center gap-2 px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl">
                                <span class="text-xs font-black text-slate-400 uppercase tracking-widest">PTL</span>
                                <span class="text-sm font-semibold text-slate-700">{{ $project->ptl_name ?? '—' }}</span>
                            </div>
                        </div>

                        {{-- Disposisi PTL --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5 font-inter">Disposisi PTL</label>
                            <select name="ptl_disposition"
                                    class="block w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white">
                                <option value="">— Pilih Disposisi PTL —</option>
                                @foreach($ptlUsers as $ptl)
                                    <option value="{{ $ptl->name }}" {{ old('ptl_disposition', $project->ptl_disposition) == $ptl->name ? 'selected' : '' }}>
                                        {{ $ptl->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Konfirmasi PTL --}}
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Konfirmasi PTL</label>
                            <input type="text" name="ptl_confirmation" 
                                   value="{{ old('ptl_confirmation', $project->ptl_confirmation === '0' ? '' : $project->ptl_confirmation) }}"
                                   placeholder="Masukkan konfirmasi PTL..."
                                   class="block w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white">
                        </div>

                        {{-- Kendala PA --}}
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                                Kendala PA
                                <span class="ml-2 px-2 py-0.5 bg-amber-100 text-amber-700 text-[10px] font-black rounded-full uppercase tracking-widest">Wajib diisi</span>
                            </label>
                            <input type="text" name="pa_constraint" value="{{ old('pa_constraint', $project->pa_constraint) }}"
                                   placeholder="mis: Tidak Ada Kendala / 04.03-Gangguan Fiber Eksisting"
                                   class="block w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-700 placeholder-slate-300 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent transition bg-white">
                            <p class="mt-1.5 text-[11px] text-slate-400">Field ini mengontrol Workflow Lock — Note Weekly tidak bisa diisi jika kosong.</p>
                        </div>
                    </div>
                </div>

                {{-- ── CARD 3: Target & Tanggal ── --}}
                <div class="bg-white rounded-[16px] shadow-sm border border-slate-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-violet-50 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">Target & Tanggal SLA</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Target aktivasi, RFS, dan penyelesaian aktual</p>
                        </div>
                    </div>
                    <div class="p-8 grid grid-cols-1 sm:grid-cols-2 gap-6">
                        {{-- Target Aktivasi --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Target Aktivasi</label>
                            <input type="date" name="target_activation" value="{{ old('target_activation', $project->target_activation?->format('Y-m-d')) }}"
                                   class="block w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white">
                            <p class="mt-1 text-[11px] text-slate-400">SLA komersial — janji kepada pelanggan</p>
                        </div>

                        {{-- Target RFS --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Target RFS</label>
                            <input type="date" name="target_rfs" value="{{ old('target_rfs', $project->target_rfs?->format('Y-m-d')) }}"
                                   class="block w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white">
                            <p class="mt-1 text-[11px] text-slate-400">Target teknis lapangan (Ready For Service)</p>
                        </div>

                        {{-- Target Penyelesaian --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Target Penyelesaian</label>
                            <input type="date" name="target_date" value="{{ old('target_date', $project->target_date?->format('Y-m-d')) }}"
                                   class="block w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white">
                            <p class="mt-1 text-[11px] text-slate-400">Estimasi aktual (diupdate saat ada kendala)</p>
                        </div>

                        {{-- Created Date --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Created Date (CREATEDON)</label>
                            <input type="date" value="{{ old('created_date', $project->created_date?->format('Y-m-d')) }}" disabled
                                   class="block w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-500 bg-slate-50 focus:outline-none transition cursor-not-allowed">
                            <input type="hidden" name="created_date" value="{{ old('created_date', $project->created_date?->format('Y-m-d')) }}">
                            <p class="mt-1 text-[11px] font-bold text-red-500">Dikunci mutlak oleh sistem (Audit Trail). Tidak dapat diubah.</p>
                        </div>
                    </div>
                </div>

                {{-- ── CARD 4: Catatan ── --}}
                <div class="bg-white rounded-[16px] shadow-sm border border-slate-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">Catatan Tambahan</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Remark / informasi tambahan proyek</p>
                        </div>
                    </div>
                    <div class="p-8">
                        <textarea name="notes" rows="4"
                                  placeholder="Tulis catatan atau remark tambahan di sini..."
                                  class="block w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 placeholder-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white resize-none">{{ old('notes', $project->notes) }}</textarea>
                    </div>
                </div>

                {{-- ── ACTION BUTTONS ── --}}
                <div class="flex items-center justify-between py-2">
                    <p class="text-xs text-slate-400">
                        <span class="text-red-400 font-bold">*</span> Field wajib diisi
                    </p>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('projects.show', $project) }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 transition shadow-sm">
                            Batal
                        </a>
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-xl shadow-sm shadow-blue-200 hover:shadow-blue-300 transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Simpan Perubahan
                        </button>
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>
@endsection
