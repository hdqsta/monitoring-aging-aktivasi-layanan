@extends('layouts.app')

@section('title', 'Manajemen Proyek')

@section('content')
<div class="py-8 bg-[#F8FAFC] min-h-screen font-inter">
    <div class="max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
        
        {{-- Header & Global Actions --}}
        <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Manajemen Proyek</h1>
                <p class="text-slate-500 font-medium mt-1">Kelola, filter, dan pantau status aktivasi seluruh proyek.</p>
            </div>
            <div class="flex items-center gap-3">
                @if(Auth::user()->role !== 'PTL')
                <a href="{{ route('import.index') }}" class="inline-flex items-center px-5 py-2.5 bg-white border border-emerald-200 rounded-xl text-sm font-semibold text-emerald-700 hover:bg-emerald-50 shadow-sm transition-all duration-200">
                    <svg class="mr-2 -ml-0.5 h-4 w-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    Import Data
                </a>
                @endif
            </div>
        </div>

        @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 rounded-r-xl shadow-sm font-semibold text-sm">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-r-xl shadow-sm font-semibold text-sm">
            {{ session('error') }}
        </div>
        @endif

        @if(session('warnings'))
        <div x-data="{ open: false }" class="mb-6 p-5 bg-amber-50 border-l-4 border-amber-500 text-amber-900 rounded-r-xl shadow-sm space-y-3">
            <button @click="open = !open" class="w-full flex items-center justify-between font-black text-amber-800 text-sm focus:outline-none select-none">
                <div class="flex items-center gap-2">
                    <svg class="h-5 w-5 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span>Peringatan Laporan Impor ({{ count(session('warnings')) }} Baris Dilewati / Disesuaikan):</span>
                </div>
                <svg class="h-5 w-5 text-amber-600 transform transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div x-show="open" style="display: none;" class="mt-3 border-t border-amber-200/50 pt-3">
                <ul class="list-disc pl-5 text-xs text-amber-700 space-y-1.5 font-medium">
                    @foreach(session('warnings') as $warning)
                        <li>{{ $warning }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif

        {{-- Advanced Filtering Section --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 mb-6">
            <form method="GET" id="filterForm" class="space-y-4">
                <div class="flex flex-col lg:flex-row lg:items-end gap-4">
                    {{-- Search Bar --}}
                    <div class="flex-1 relative">
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-1.5">Pencarian</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari IDPA, customer, produk, PTL, disposisi..." class="block w-full pl-10 pr-4 py-2 bg-slate-50 border-transparent rounded-xl text-xs font-semibold text-slate-900 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                        </div>
                    </div>

                    {{-- Filter Dropdowns --}}
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-3 flex-[2.5]">
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-1.5">Wilayah</label>
                            <select name="wilayah" class="block w-full py-2 px-3 bg-slate-50 border-transparent rounded-xl text-xs font-semibold text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all cursor-pointer">
                                <option value="">Semua Wilayah</option>
                                @foreach($picSubBidangs as $pic)
                                <option value="{{ $pic }}" {{ request('wilayah') == $pic ? 'selected' : '' }}>{{ $pic }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-1.5">Status</label>
                            <select name="status" class="block w-full py-2 px-3 bg-slate-50 border-transparent rounded-xl text-xs font-semibold text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all cursor-pointer">
                                <option value="">Semua Status</option>
                                <option value="On Progress" {{ request('status') == 'On Progress' ? 'selected' : '' }}>On Progress</option>
                                <option value="Terkendala" {{ request('status') == 'Terkendala' ? 'selected' : '' }}>Terkendala</option>
                                <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-1.5">Aging Level</label>
                            <select name="aging_level" class="block w-full py-2 px-3 bg-slate-50 border-transparent rounded-xl text-xs font-semibold text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all cursor-pointer">
                                <option value="">Semua Aging</option>
                                <option value="On Track" {{ request('aging_level') == 'On Track' ? 'selected' : '' }}>On Track</option>
                                <option value="Warning" {{ request('aging_level') == 'Warning' ? 'selected' : '' }}>Warning</option>
                                <option value="Critical" {{ request('aging_level') == 'Critical' ? 'selected' : '' }}>Critical</option>
                                <option value="Overdue" {{ request('aging_level') == 'Overdue' ? 'selected' : '' }}>Overdue</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-1.5">Kendala PA</label>
                            <select name="pa_status" class="block w-full py-2 px-3 bg-slate-50 border-transparent rounded-xl text-xs font-semibold text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all cursor-pointer">
                                <option value="">Semua Kendala</option>
                                @foreach($paConstraints as $constraint)
                                <option value="{{ $constraint }}" {{ request('pa_status') == $constraint ? 'selected' : '' }}>{{ $constraint }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-1.5">Status Target</label>
                            <select name="rfs_status" class="block w-full py-2 px-3 bg-slate-50 border-transparent rounded-xl text-xs font-semibold text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 transition-all cursor-pointer">
                                <option value="">Semua Target</option>
                                <option value="terlewat" {{ request('rfs_status') == 'terlewat' ? 'selected' : '' }}>RFS Terlewat</option>
                                <option value="overdue" {{ request('rfs_status') == 'overdue' ? 'selected' : '' }}>Aktivasi Terlewat (Overdue)</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="submit" class="inline-flex items-center px-5 py-2 bg-slate-900 text-white rounded-xl text-xs font-bold hover:bg-slate-800 transition-all h-[36px]">
                            Filter
                        </button>
                        @if(request()->anyFilled(['search', 'wilayah', 'status', 'aging_level', 'pa_status', 'rfs_status']))
                        <a href="{{ route('projects.index') }}" class="inline-flex items-center px-4 py-2 text-red-600 font-bold text-xs hover:bg-red-50 rounded-xl transition-all h-[36px]">
                            Reset
                        </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        {{-- Bulk Action Bar (Contextual) --}}
        <div id="bulkActionBar" class="hidden sticky top-4 z-40 bg-slate-900 text-white rounded-2xl shadow-2xl p-4 mb-6 transition-all duration-300 transform translate-y-0 border border-slate-700 animate-in fade-in slide-in-from-top-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-6 pl-2">
                    <div class="flex items-center gap-3">
                        <div class="h-8 w-8 bg-blue-500 text-white rounded-lg flex items-center justify-center font-black text-xs" id="selectedCountBadge">0</div>
                        <span class="text-sm font-bold text-slate-200">Proyek dipilih</span>
                    </div>
                    <div class="h-6 w-px bg-slate-700"></div>
                    <label class="flex items-center cursor-pointer group">
                        <input type="checkbox" id="selectAll" class="h-4 w-4 rounded border-slate-700 bg-slate-800 text-blue-500 focus:ring-blue-500 focus:ring-offset-slate-900">
                        <span class="ml-2 text-xs font-bold text-slate-400 group-hover:text-slate-200 transition-colors">Pilih Semua di Halaman Ini</span>
                    </label>
                </div>
                <div class="flex items-center gap-3">
                    <button onclick="exportSelected()" class="inline-flex items-center px-4 py-2 bg-slate-800 text-slate-300 rounded-lg text-xs font-black uppercase tracking-widest hover:bg-slate-700 transition-all border border-slate-700">
                        <svg class="mr-2 h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Export
                    </button>
                    @if(auth()->user()->role === 'Admin')
                    <button onclick="deleteSelected()" class="inline-flex items-center px-4 py-2 bg-red-600/10 text-red-500 rounded-lg text-xs font-black uppercase tracking-widest hover:bg-red-600 hover:text-white transition-all border border-red-500/20">
                        <svg class="mr-2 h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Hapus Terpilih
                    </button>
                    @endif
                    <button onclick="cancelSelection()" class="p-2 text-slate-400 hover:text-white transition-colors">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- High-Performance Data Table --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden relative">
            <div class="overflow-x-auto overflow-y-auto max-h-[70vh] scrollbar-thin scrollbar-thumb-slate-200">
                <table class="min-w-full border-separate border-spacing-0">
                    <thead class="sticky top-0 z-30">
                        <tr class="bg-slate-50">
                            <th class="px-4 py-4 text-left border-b border-slate-100 first:rounded-tl-2xl">
                                <input type="checkbox" id="selectAllHeader" class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                            </th>
                            <th class="px-4 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 whitespace-nowrap">IDPA</th>
                            <th class="px-4 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 whitespace-nowrap">Produk</th>
                            <th class="px-4 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 whitespace-nowrap">Customer</th>
                            <th class="px-4 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 whitespace-nowrap">Alamat</th>
                            <th class="px-4 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 whitespace-nowrap">Jenis Mutasi</th>
                            <th class="px-4 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 whitespace-nowrap text-center">Tgl Aktivasi</th>
                            <th class="px-4 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 whitespace-nowrap text-center">Tgl RFS</th>
                            <th class="px-4 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 whitespace-nowrap">Status PA</th>
                            <th class="px-4 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 whitespace-nowrap">Status Inst.</th>
                            <th class="px-4 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 whitespace-nowrap">PTL</th>
                            <th class="px-4 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 whitespace-nowrap">Disposisi</th>
                            <th class="px-4 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 whitespace-nowrap">Kendala</th>
                            <th class="px-4 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 whitespace-nowrap text-center">Umur</th>
                            <th class="px-4 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 whitespace-nowrap text-center">Overdue</th>
                            <th class="px-4 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 whitespace-nowrap last:rounded-tr-2xl text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-100">
                        @forelse($projects as $project)
                        <tr class="hover:bg-slate-50/80 transition-all cursor-pointer group" onclick="openDetailModal({{ $project->id }})">
                            <td class="px-4 py-4 whitespace-nowrap" onclick="event.stopPropagation()">
                                <input type="checkbox" class="project-checkbox h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500" value="{{ $project->id }}">
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="text-sm font-black text-blue-600 group-hover:underline">{{ $project->project_number }}</span>
                                <div class="text-[10px] font-bold text-slate-400 mt-0.5" title="Tanggal Pembuatan Proyek (Created On)">Created: {{ $project->created_on?->format('d/m/y') ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold text-slate-700 max-w-[150px] truncate" title="{{ $project->product_name }}">{{ $project->product_name ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="text-sm font-black text-slate-900 truncate max-w-[180px]" title="{{ $project->customer_name }}">{{ $project->customer_name }}</div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="text-[11px] font-medium text-slate-500 max-w-[200px] truncate" title="{{ $project->address }}">{{ $project->address ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="text-xs font-bold text-slate-600">{{ $project->mutation_type ?? '-' }}</span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-center">
                                <span class="text-xs font-bold text-slate-600">{{ $project->target_activation?->format('d/m/y') ?? '-' }}</span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-center">
                                <span class="text-xs font-bold text-slate-600">{{ $project->target_rfs?->format('d/m/y') ?? '-' }}</span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                @if($project->pa_status)
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-black bg-blue-50 text-blue-700 uppercase tracking-wider border border-blue-100">{{ $project->pa_status }}</span>
                                @else
                                <span class="text-slate-300">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-xs font-semibold text-slate-600 max-w-[120px] truncate">{{ $project->installation_status ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-xs font-bold text-slate-700 truncate max-w-[100px]">{{ $project->ptl_name ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-xs font-medium text-slate-500 max-w-[120px] truncate" title="{{ $project->ptl_disposition }}">{{ $project->ptl_disposition ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-xs font-medium text-slate-500 max-w-[120px] truncate" title="{{ $project->pa_constraint }}">{{ $project->pa_constraint ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-center">
                                @php
                                    $agingColors = [
                                        'On Track' => 'bg-emerald-500',
                                        'Warning' => 'bg-amber-400',
                                        'Critical' => 'bg-orange-500',
                                        'Overdue' => 'bg-red-600'
                                    ];
                                    $agingClass = $agingColors[$project->aging_level] ?? 'bg-slate-400';
                                @endphp
                                <div class="flex flex-col items-center">
                                    <span class="text-xs font-black text-slate-900">{{ $project->aging_days }}d</span>
                                    <div class="w-8 h-1 rounded-full {{ $agingClass }} mt-1 opacity-80"></div>
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-center">
                                @if($project->overdue_days > 0)
                                <span class="text-xs font-black text-red-600 animate-pulse">{{ $project->overdue_days }}d</span>
                                @else
                                <span class="text-xs font-bold text-slate-300">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-center">
                                @php
                                    $statusClasses = [
                                        'On Progress' => 'bg-amber-100 text-amber-700 border-amber-200',
                                        'Terkendala' => 'bg-red-100 text-red-700 border-red-200',
                                        'Selesai' => 'bg-emerald-100 text-emerald-700 border-emerald-200'
                                    ];
                                    $class = $statusClasses[$project->status] ?? 'bg-slate-100 text-slate-600 border-slate-200';
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-black uppercase tracking-widest border {{ $class }}">
                                    {{ $project->status }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="16" class="px-8 py-20 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="h-20 w-20 bg-slate-50 rounded-full flex items-center justify-center mb-4 border border-slate-100">
                                        <svg class="h-10 w-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </div>
                                    <h4 class="text-lg font-bold text-slate-900">Belum ada proyek</h4>
                                    <p class="text-sm font-medium text-slate-500 mt-1 max-w-xs">Tidak ditemukan proyek dengan kriteria filter yang Anda gunakan.</p>
                                    <button onclick="window.location.href='{{ route('projects.index') }}'" class="mt-4 px-4 py-2 bg-white border border-slate-200 rounded-lg text-sm font-bold text-slate-700 hover:bg-slate-50 transition-all">Hapus Semua Filter</button>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- Pagination --}}
            <div class="px-6 py-4 bg-white border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <span class="text-sm text-slate-500 font-medium">
                        Showing
                        <span class="font-bold text-slate-800">{{ $projects->firstItem() ?? 0 }}</span>
                        to
                        <span class="font-bold text-slate-800">{{ $projects->lastItem() ?? 0 }}</span>
                        of
                        <span class="font-bold text-slate-800">{{ $projects->total() }}</span>
                        results
                    </span>
                    <div class="flex items-center gap-2">
                        <label class="text-xs font-bold text-slate-400 uppercase tracking-widest whitespace-nowrap">Tampilkan</label>
                        <form method="GET" action="{{ route('projects.index') }}" id="perPageForm" class="flex items-center gap-1.5">
                            @foreach(request()->except(['page', 'per_page']) as $key => $value)
                                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                            @endforeach
                            <input type="number"
                                   name="per_page"
                                   value="{{ request('per_page', 20) }}"
                                   min="5"
                                   max="500"
                                   class="w-20 py-1.5 px-3 bg-slate-50 border border-slate-200 rounded-lg text-sm font-bold text-slate-700 text-center focus:ring-2 focus:ring-blue-500 focus:border-blue-400 focus:bg-white transition-all"
                                   onkeydown="if(event.key==='Enter'){event.preventDefault();document.getElementById('perPageForm').submit();}"
                            >
                            <button type="submit"
                                    class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-white text-xs font-bold rounded-lg transition-all">
                                Tampilkan
                            </button>
                        </form>
                        <span class="text-xs text-slate-400">baris</span>
                    </div>
                </div>
                <div>
                    {{ $projects->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Detail Modal (Slide-over) --}}
<div id="detailModal" class="hidden fixed inset-0 z-[100] overflow-hidden" aria-labelledby="slide-over-title" role="dialog" aria-modal="true">
    <div class="absolute inset-0 overflow-hidden">
        {{-- Background backdrop --}}
        <div class="absolute inset-0 bg-slate-900 bg-opacity-50 transition-opacity backdrop-blur-sm" onclick="closeDetailModal()"></div>
        
        <div class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full pl-10">
            <div class="pointer-events-auto w-screen max-w-2xl transform transition-all duration-500 sm:duration-700 translate-x-full" id="detailModalPanel">
                <div class="flex h-full flex-col overflow-y-scroll bg-white shadow-2xl rounded-l-[32px] border-l border-slate-200">
                    <div class="px-8 py-8 sm:px-10">
                        <div class="flex items-start justify-between">
                            <div>
                                <h2 class="text-2xl font-black text-slate-900 tracking-tight" id="slide-over-title">Detail Proyek</h2>
                                <p class="mt-1 text-sm font-bold text-slate-400 uppercase tracking-widest" id="detailProjectNumber">IDPA: #000000</p>
                            </div>
                            <div class="ml-3 flex h-7 items-center">
                                <button type="button" onclick="closeDetailModal()" class="rounded-xl bg-slate-50 p-2 text-slate-400 hover:text-slate-500 hover:bg-slate-100 transition-all focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <span class="sr-only">Close panel</span>
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="relative flex-1 px-8 pb-12 sm:px-10">
                        {{-- Modal Content Placeholder --}}
                        <div id="detailModalContent" class="space-y-8">
                            <div class="flex flex-col items-center justify-center py-20">
                                <div class="animate-spin rounded-full h-12 w-12 border-4 border-slate-100 border-t-blue-600"></div>
                                <p class="mt-4 text-sm font-bold text-slate-500 italic tracking-wide">Memuat data proyek...</p>
                            </div>
                        </div>
                    </div>

                    {{-- Footer Actions --}}
                    <div id="detailModalFooter" class="hidden px-8 py-6 border-t border-slate-100 bg-slate-50 sm:px-10 rounded-bl-[32px]">
                        <div class="flex justify-end gap-3">
                            <button type="button" onclick="closeDetailModal()" class="px-6 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-700 hover:bg-slate-50 transition-all">Tutup</button>
                            @if(Auth::user()->isAdmin() || Auth::user()->role === 'Officer')
                            <a id="editProjectBtn" href="#" class="px-6 py-2.5 bg-blue-600 text-white rounded-xl text-sm font-bold hover:bg-blue-700 shadow-sm shadow-blue-100 transition-all">Edit Proyek</a>
                            @endif
                            @if(Auth::user()->role === 'PTL')
                            <a id="updateProgressBtn" href="#" class="px-6 py-2.5 bg-emerald-600 text-white rounded-xl text-sm font-bold hover:bg-emerald-700 shadow-sm shadow-emerald-100 transition-all">Update Progress</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Selection Management
    const checkboxes = document.querySelectorAll('.project-checkbox');
    const selectAllHeader = document.getElementById('selectAllHeader');
    const selectAllSticky = document.getElementById('selectAll');
    const bulkActionBar = document.getElementById('bulkActionBar');
    const selectedCountBadge = document.getElementById('selectedCountBadge');

    function updateSelectionUI() {
        const checkedBoxes = document.querySelectorAll('.project-checkbox:checked');
        const count = checkedBoxes.length;
        
        if (count > 0) {
            bulkActionBar.classList.remove('hidden');
            selectedCountBadge.textContent = count;
        } else {
            bulkActionBar.classList.add('hidden');
        }

        selectAllHeader.checked = (count === checkboxes.length && checkboxes.length > 0);
        selectAllSticky.checked = (count === checkboxes.length && checkboxes.length > 0);
    }

    checkboxes.forEach(cb => {
        cb.addEventListener('change', updateSelectionUI);
    });

    selectAllHeader.addEventListener('change', function() {
        checkboxes.forEach(cb => cb.checked = this.checked);
        updateSelectionUI();
    });

    selectAllSticky.addEventListener('change', function() {
        checkboxes.forEach(cb => cb.checked = this.checked);
        updateSelectionUI();
    });

    function cancelSelection() {
        checkboxes.forEach(cb => cb.checked = false);
        updateSelectionUI();
    }

    // Modal Management
    function openDetailModal(projectId) {
        const modal = document.getElementById('detailModal');
        const panel = document.getElementById('detailModalPanel');
        const content = document.getElementById('detailModalContent');
        const footer = document.getElementById('detailModalFooter');
        
        modal.classList.remove('hidden');
        setTimeout(() => {
            panel.classList.remove('translate-x-full');
        }, 10);

        // Reset content to loading state
        content.innerHTML = `
            <div class="flex flex-col items-center justify-center py-20">
                <div class="animate-spin rounded-full h-12 w-12 border-4 border-slate-100 border-t-blue-600"></div>
                <p class="mt-4 text-sm font-bold text-slate-500 italic tracking-wide">Memuat data proyek...</p>
            </div>
        `;
        footer.classList.add('hidden');

        // Fetch project details
        fetch(`/projects/${projectId}/detail`)
            .then(response => response.text())
            .then(html => {
                content.innerHTML = html;
                footer.classList.remove('hidden');
                
                const editBtn = document.getElementById('editProjectBtn');
                if (editBtn) editBtn.href = `/projects/${projectId}/edit`;
                
                const progressBtn = document.getElementById('updateProgressBtn');
                if (progressBtn) progressBtn.href = `/projects/${projectId}/progress-form`;
                
                // Get project number from detail content if possible or via another data point
                const projectNumElement = content.querySelector('[data-project-number]');
                if (projectNumElement) {
                    document.getElementById('detailProjectNumber').textContent = `IDPA: #${projectNumElement.dataset.projectNumber}`;
                }
            })
            .catch(error => {
                content.innerHTML = `
                    <div class="flex flex-col items-center justify-center py-20 text-center">
                        <div class="h-16 w-16 bg-red-50 text-red-500 rounded-full flex items-center justify-center mb-4">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h4 class="text-lg font-bold text-slate-900">Gagal memuat data</h4>
                        <p class="text-sm font-medium text-slate-500 mt-1">Terjadi kesalahan saat mengambil detail proyek. Silakan coba lagi.</p>
                        <button onclick="openDetailModal(${projectId})" class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-bold">Coba Lagi</button>
                    </div>
                `;
            });
    }

    function closeDetailModal() {
        const modal = document.getElementById('detailModal');
        const panel = document.getElementById('detailModalPanel');
        
        panel.classList.add('translate-x-full');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 500);
    }

    // Bulk Actions
    function deleteSelected() {
        const checkedBoxes = document.querySelectorAll('.project-checkbox:checked');
        const ids = Array.from(checkedBoxes).map(cb => cb.value);

        Swal.fire({
            title: 'Konfirmasi',
            text: `Apakah Anda yakin ingin menghapus ${ids.length} proyek terpilih? Tindakan ini tidak dapat dibatalkan.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#DC2626',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('{{ route('projects.bulk-delete') }}', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ ids: ids })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: 'Proyek terpilih berhasil dihapus.',
                            confirmButtonColor: '#2563EB'
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: 'Gagal menghapus proyek: ' + data.message,
                            confirmButtonColor: '#2563EB'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Kesalahan',
                        text: 'Terjadi kesalahan: ' + error,
                        confirmButtonColor: '#2563EB'
                    });
                });
            }
        });
    }

    function exportSelected() {
        const checkedBoxes = document.querySelectorAll('.project-checkbox:checked');
        const ids = Array.from(checkedBoxes).map(cb => cb.value);
        // Implement export logic here - usually a form submit to an export route
        alert(`Mengekspor ${ids.length} proyek...`);
    }
</script>
@endsection
