@extends('layouts.app')

@section('title', 'Update Progress - ' . $project->project_number)

@section('content')
<div class="py-10 bg-[#F8FAFC] min-h-screen font-inter">
    <div class="max-w-4xl mx-auto px-6 sm:px-8 lg:px-12">
        
        {{-- Breadcrumbs & Header --}}
        <div class="mb-8">
            <nav class="flex mb-3" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2 text-sm font-medium text-slate-500">
                    <li><a href="{{ route('projects.index') }}" class="hover:text-slate-700">Proyek</a></li>
                    <li>
                        <svg class="h-4 w-4 flex-shrink-0 text-slate-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd"/>
                        </svg>
                    </li>
                    <li><a href="{{ route('projects.show', $project) }}" class="hover:text-slate-700 font-mono text-xs">{{ $project->project_number }}</a></li>
                    <li>
                        <svg class="h-4 w-4 flex-shrink-0 text-slate-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd"/>
                        </svg>
                    </li>
                    <li class="text-slate-900 font-semibold">Update Progress</li>
                </ol>
            </nav>
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Update Progress Proyek</h1>
                    <p class="text-slate-500 mt-1 text-sm font-medium font-mono">{{ $project->project_number }}</p>
                </div>
                <a href="{{ route('projects.show', $project) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>

        {{-- Project Summary --}}
        <div class="bg-white rounded-[16px] shadow-sm border border-slate-100 overflow-hidden mb-6">
            <div class="p-6 grid grid-cols-2 md:grid-cols-5 gap-6 text-sm">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">IDPA</p>
                    <p class="font-mono font-bold text-slate-900 mt-1 whitespace-nowrap">{{ $project->project_number }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal Dibuat</p>
                    <p class="font-bold text-slate-700 mt-1 whitespace-nowrap">{{ $project->created_on?->format('d M Y') ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Customer</p>
                    <p class="font-bold text-slate-700 mt-1">{{ $project->customer_name }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Wilayah</p>
                    <p class="font-bold text-slate-700 mt-1">{{ $project->pic_sub_bidang ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Aging</p>
                    <div class="flex flex-col items-start gap-1 mt-1">
                        <span class="font-bold text-slate-900 whitespace-nowrap">{{ $project->aging_days }} hari</span>
                        <span class="text-[9px] font-extrabold px-2 py-0.5 rounded-full uppercase tracking-wider whitespace-nowrap
                            @if($project->aging_level === 'On Track') bg-green-50 text-green-700 border border-green-200
                            @elseif($project->aging_level === 'Warning') bg-yellow-50 text-yellow-700 border border-yellow-200
                            @elseif($project->aging_level === 'Critical') bg-orange-50 text-orange-700 border border-orange-200
                            @else bg-red-50 text-red-700 border border-red-200 @endif">{{ $project->aging_level }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Progress Update Form --}}
        <div class="bg-white rounded-[16px] shadow-sm border border-slate-100 overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Data Progress</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Input perkembangan status pekerjaan aktivasi</p>
                </div>
            </div>

            <div class="p-8">
                @if ($errors->any())
                <div class="mb-6 flex items-start gap-3 px-5 py-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                    <svg class="w-5 h-5 text-red-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <ul class="space-y-1 font-medium">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('projects.progress.update', $project) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Kendala PA Custom Dropdown --}}
                        <div class="col-span-2" x-data="{
                            open: false,
                            selected: '{{ $project->pa_constraint ?? '' }}',
                            customVal: '{{ $project->pa_constraint && !in_array($project->pa_constraint, ['Tidak Ada Kendala', 'Sesuai SLA', 'Menunggu Investigasi Lapangan', '00 Tidak Ada Kendala']) ? $project->pa_constraint : '' }}',
                            isCustom: false,
                            init() {
                                const standardOptions = ['Tidak Ada Kendala', 'Sesuai SLA', 'Menunggu Investigasi Lapangan', '00 Tidak Ada Kendala'];
                                if (this.selected && !standardOptions.includes(this.selected)) {
                                    this.isCustom = true;
                                    this.selected = '__custom__';
                                }
                            },
                            selectOption(value) {
                                this.selected = value;
                                if (value === '__custom__') {
                                    this.isCustom = true;
                                } else {
                                    this.isCustom = false;
                                    this.customVal = '';
                                }
                                this.open = false;
                            },
                            get label() {
                                if (this.selected === 'Tidak Ada Kendala' || this.selected === '00 Tidak Ada Kendala') return '🟢 Tidak Ada Kendala';
                                if (this.selected === 'Sesuai SLA') return '🔵 Sesuai SLA';
                                if (this.selected === 'Menunggu Investigasi Lapangan') return '🟡 Menunggu Investigasi Lapangan';
                                if (this.selected === '__custom__') return '⚙️ Lainnya (tulis manual)';
                                return '-- Pilih Kendala PA --';
                            }
                        }" @click.outside="open = false">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                                Kendala PA <span class="text-red-500">*</span>
                            </label>
                            
                            <div class="relative">
                                <button type="button" @click="open = !open"
                                        class="w-full flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-left transition hover:bg-slate-50">
                                    <span x-text="label"></span>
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
                                    
                                    <button type="button" @click="selectOption('Tidak Ada Kendala')"
                                            class="w-full flex items-center px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition text-left font-semibold">
                                        <span class="mr-2.5 inline-block w-2.5 h-2.5 rounded-full bg-green-500"></span>
                                        Tidak Ada Kendala
                                        <span x-show="selected === 'Tidak Ada Kendala' || selected === '00 Tidak Ada Kendala'" class="ml-auto text-blue-600">✓</span>
                                    </button>
                                    
                                    <button type="button" @click="selectOption('Sesuai SLA')"
                                            class="w-full flex items-center px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition text-left font-semibold">
                                        <span class="mr-2.5 inline-block w-2.5 h-2.5 rounded-full bg-blue-500"></span>
                                        Sesuai SLA
                                        <span x-show="selected === 'Sesuai SLA'" class="ml-auto text-blue-600">✓</span>
                                    </button>
                                    
                                    <button type="button" @click="selectOption('Menunggu Investigasi Lapangan')"
                                            class="w-full flex items-center px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition text-left font-semibold">
                                        <span class="mr-2.5 inline-block w-2.5 h-2.5 rounded-full bg-yellow-500"></span>
                                        Menunggu Investigasi Lapangan
                                        <span x-show="selected === 'Menunggu Investigasi Lapangan'" class="ml-auto text-blue-600">✓</span>
                                    </button>
                                    
                                    <div class="h-px bg-slate-100 my-1"></div>
                                    
                                    <button type="button" @click="selectOption('__custom__')"
                                            class="w-full flex items-center px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition text-left font-semibold">
                                        <span class="mr-2.5 inline-block w-2.5 h-2.5 rounded-full bg-slate-400"></span>
                                        Lainnya (tulis manual)
                                        <span x-show="selected === '__custom__'" class="ml-auto text-blue-600">✓</span>
                                    </button>
                                </div>
                            </div>

                            <input type="hidden" name="pa_constraint" :value="isCustom ? customVal : (selected === '00 Tidak Ada Kendala' ? 'Tidak Ada Kendala' : selected)">

                            <div x-show="isCustom" x-transition class="mt-3" style="display: none;">
                                <input type="text" x-model="customVal"
                                       placeholder="Tulis kendala spesifik..."
                                       class="block w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-900 placeholder-slate-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white"
                                       :required="isCustom">
                            </div>
                            
                            <p class="mt-2 text-[10px] text-slate-400 font-medium">NULL dan "Tidak Ada Kendala" adalah kondisi berbeda. NULL = belum lapor, "Tidak Ada Kendala" = kondisi normal eksplisit.</p>
                        </div>

                        {{-- Target RFS --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Target RFS</label>
                            <input type="date" name="target_rfs" value="{{ $project->target_rfs?->format('Y-m-d') }}"
                                   class="block w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white">
                        </div>

                        {{-- Konfirmasi PTL (Safe-guard raw '0') --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Konfirmasi PTL</label>
                            <input type="text" name="ptl_confirmation" 
                                   value="{{ $project->ptl_confirmation === '0' ? '' : $project->ptl_confirmation }}"
                                   placeholder="Masukkan konfirmasi (contoh: Link Ok, BAI Ready...)"
                                   class="block w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white">
                        </div>

                        {{-- Disposisi PTL (Read-Only for PTL) --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Disposisi PTL</label>
                            <div class="flex items-center gap-2 px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl">
                                <span class="text-xs font-black text-slate-400 uppercase tracking-widest">DISPOSISI</span>
                                <span class="text-sm font-semibold text-slate-700">{{ $project->ptl_disposition ?? '—' }}</span>
                            </div>
                        </div>

                        {{-- Status Pekerjaan Custom Dropdown --}}
                        <div x-data="{
                            open: false,
                            selected: '{{ $project->status }}',
                            selectOption(value) {
                                this.selected = value;
                                this.open = false;
                            }
                        }" @click.outside="open = false" class="relative">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Status Pekerjaan</label>
                            
                            <button type="button" @click="open = !open"
                                    class="w-full flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-900 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-left transition hover:bg-slate-50">
                                <span class="inline-flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full" :class="{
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
                                    <span class="mr-2.5 inline-block w-2 h-2 rounded-full bg-yellow-500"></span>
                                    On Progress
                                    <span x-show="selected === 'On Progress'" class="ml-auto text-blue-600">✓</span>
                                </button>
                                
                                <button type="button" @click="selectOption('Terkendala')"
                                        class="w-full flex items-center px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition text-left font-semibold">
                                    <span class="mr-2.5 inline-block w-2 h-2 rounded-full bg-red-500"></span>
                                    Terkendala
                                    <span x-show="selected === 'Terkendala'" class="ml-auto text-blue-600">✓</span>
                                </button>
                                
                                <button type="button" @click="selectOption('Selesai')"
                                        class="w-full flex items-center px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition text-left font-semibold">
                                    <span class="mr-2.5 inline-block w-2 h-2 rounded-full bg-green-500"></span>
                                    Selesai
                                    <span x-show="selected === 'Selesai'" class="ml-auto text-blue-600">✓</span>
                                </button>
                            </div>

                            <input type="hidden" name="status" :value="selected">
                        </div>
                    </div>

                    <div class="flex justify-end mt-8 border-t border-slate-100 pt-6">
                        <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-xl shadow-sm shadow-blue-200 hover:shadow-blue-300 transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Simpan Progress
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Note Weekly Form — Workflow Lock --}}
        @php
            $paIsEmpty = is_null($project->pa_constraint) || trim($project->pa_constraint) === '' || trim($project->pa_constraint) === '-' || trim($project->pa_constraint) === '----';
        @endphp
        <div class="bg-white rounded-[16px] shadow-sm border border-slate-100 overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Note Weekly</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Catatan mingguan kendala dan perkembangan proyek</p>
                </div>
            </div>

            <div class="p-8">
                @if($paIsEmpty)
                <div class="mb-6 p-4 bg-amber-50 border border-amber-200 rounded-xl flex items-start gap-3">
                    <svg class="h-5 w-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <div>
                        <p class="text-sm font-bold text-amber-800">Workflow Lock Aktif</p>
                        <p class="text-sm text-amber-700 mt-0.5">Note Weekly Progress terkunci karena Kendala PA belum diisi. Isi dan simpan Kendala PA terlebih dahulu.</p>
                    </div>
                </div>
                @endif

                <form action="{{ route('projects.notes.store', $project) }}" method="POST">
                    @csrf
                    <div class="space-y-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Note Weekly Kendala</label>
                            <textarea name="kendala" rows="3"
                                      class="block w-full rounded-xl border px-4 py-3 text-sm text-slate-700 placeholder-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition bg-white resize-none {{ $paIsEmpty ? 'border-slate-200 bg-slate-50 cursor-not-allowed text-slate-400' : 'border-slate-200' }}"
                                      placeholder="{{ $paIsEmpty ? 'Isi Kendala PA terlebih dahulu.' : 'Tulis kendala mingguan...' }}"
                                      {{ $paIsEmpty ? 'disabled' : '' }}>{{ old('kendala') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Note Weekly Progress</label>
                            <textarea name="progress" rows="3"
                                      class="block w-full rounded-xl border px-4 py-3 text-sm text-slate-700 placeholder-slate-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition bg-white resize-none {{ $paIsEmpty ? 'border-slate-200 bg-slate-50 cursor-not-allowed text-slate-400' : 'border-slate-200' }}"
                                      placeholder="{{ $paIsEmpty ? 'Isi Kendala PA terlebih dahulu.' : 'Tulis progress mingguan...' }}"
                                      {{ $paIsEmpty ? 'disabled' : '' }}>{{ old('progress') }}</textarea>
                            <p class="mt-2 text-[10px] text-slate-400 font-medium">Field ini terkunci jika Kendala PA belum terisi. Server-side validation tetap berlaku.</p>
                        </div>

                        <div class="flex justify-end border-t border-slate-100 pt-6">
                            <button type="submit" 
                                    class="inline-flex items-center gap-2 px-6 py-2.5 text-sm font-bold rounded-xl shadow-sm transition-all duration-200 {{ $paIsEmpty ? 'bg-slate-100 text-slate-400 cursor-not-allowed shadow-none border border-slate-200' : 'bg-emerald-600 hover:bg-emerald-700 text-white hover:shadow-emerald-100' }}" 
                                    {{ $paIsEmpty ? 'disabled' : '' }}>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                </svg>
                                Simpan Note Weekly
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Note Weekly History --}}
        <div class="bg-white rounded-[16px] shadow-sm border border-slate-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Riwayat Note Weekly</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Daftar catatan kemajuan mingguan yang telah dibuat</p>
                </div>
            </div>

            <div class="p-8" id="note-weekly-list" x-data="noteWeeklyHistory()" x-init="fetchNotes()">
                <template x-if="loading">
                    <div class="text-center py-8">
                        <svg class="animate-spin h-6 w-6 mx-auto text-blue-500" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
                </template>
                <template x-if="!loading && notes.length === 0">
                    <div class="flex flex-col items-center justify-center py-8 text-center rounded-2xl border border-dashed border-slate-200">
                        <p class="text-sm font-bold text-slate-400 italic">Belum ada catatan mingguan.</p>
                    </div>
                </template>
                <div class="space-y-4">
                    <template x-for="note in notes" :key="note.id">
                        <div class="border border-slate-100 rounded-2xl p-5 hover:border-slate-200 hover:shadow-sm transition-all duration-200">
                            <div class="flex items-center justify-between mb-3 border-b border-slate-50 pb-2.5">
                                <div class="flex items-center gap-2">
                                    <div class="h-6 w-6 rounded-md bg-blue-50 flex items-center justify-center text-[10px] font-black text-blue-600" x-text="note.user_name.substring(0,2).toUpperCase()"></div>
                                    <span class="text-xs font-extrabold text-slate-800" x-text="note.user_name"></span>
                                </div>
                                <span class="text-[10px] font-semibold text-slate-400" x-text="note.created_at"></span>
                            </div>
                            <template x-if="note.kendala">
                                <div class="mb-3">
                                    <div class="flex items-center gap-1.5 mb-1">
                                        <div class="w-1.5 h-1.5 rounded-full bg-red-400"></div>
                                        <p class="text-[9px] font-black text-red-500 uppercase tracking-widest">Kendala</p>
                                    </div>
                                    <p class="text-sm font-medium text-slate-600 pl-3 leading-relaxed" x-text="note.kendala"></p>
                                </div>
                            </template>
                            <template x-if="note.progress">
                                <div>
                                    <div class="flex items-center gap-1.5 mb-1">
                                        <div class="w-1.5 h-1.5 rounded-full bg-emerald-400"></div>
                                        <p class="text-[9px] font-black text-emerald-500 uppercase tracking-widest">Progress</p>
                                    </div>
                                    <p class="text-sm font-medium text-slate-600 pl-3 leading-relaxed" x-text="note.progress"></p>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function noteWeeklyHistory() {
    return {
        notes: [],
        loading: false,
        async fetchNotes() {
            this.loading = true;
            try {
                const response = await fetch('{{ route("projects.notes.index", $project) }}', {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await response.json();
                this.notes = data.notes;
            } catch (e) { console.error(e); }
            finally { this.loading = false; }
        }
    };
}
</script>
@endsection
