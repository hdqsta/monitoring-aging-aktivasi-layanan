@extends('layouts.app')

@section('title', 'Dashboard Monitoring Aging')

@section('content')
<div class="py-10 bg-[#F8FAFC] min-h-screen font-inter">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Header Section --}}
        <div class="mb-10 flex flex-col md:flex-row md:items-end md:justify-between gap-6">
            <div class="space-y-2">
                <nav class="flex" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2 text-sm font-medium text-slate-500">
                        <li><a href="#" class="hover:text-slate-700">Home</a></li>
                        <li>
                            <svg class="h-5 w-5 flex-shrink-0 text-slate-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                            </svg>
                        </li>
                        <li class="text-slate-900">Dashboard</li>
                    </ol>
                </nav>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Monitoring Aging & Aktivasi Layanan</h1>
                <div class="flex items-center gap-2 text-sm text-slate-500 font-medium">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    Last updated: {{ now()->format('d M Y, H:i') }}
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ route('projects.index') }}" class="inline-flex items-center px-5 py-2.5 bg-white border border-slate-200 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:border-slate-300 shadow-sm transition-all duration-200">
                    <svg class="mr-2 -ml-0.5 h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                    All Projects
                </a>
                @if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Officer')
                <a href="{{ route('import.index') }}" class="inline-flex items-center px-5 py-2.5 bg-blue-600 border border-transparent rounded-xl text-sm font-semibold text-white hover:bg-blue-700 shadow-sm shadow-blue-200 hover:shadow-blue-300 transition-all duration-200">
                    <svg class="mr-2 -ml-0.5 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Import Projects
                </a>
                @endif
            </div>
        </div>


        {{-- Primary KPI Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            {{-- Total Proyek --}}
            <div class="bg-white rounded-[12px] shadow-sm border border-slate-100 p-6 hover:shadow-md transition-all duration-300 group">
                <div class="flex items-center justify-between mb-4">
                    <div class="h-12 w-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                    <span class="text-slate-400 font-medium text-xs tracking-wider uppercase">Total Proyek</span>
                </div>
                <div>
                    <p class="text-4xl font-black text-slate-900 leading-none">{{ number_format($stats['total']) }}</p>
                    <p class="mt-2 text-sm text-slate-500 font-medium">Seluruh data tercatat</p>
                </div>
            </div>

            {{-- On Progress --}}
            <div class="bg-white rounded-[12px] shadow-sm border border-slate-100 p-6 hover:shadow-md transition-all duration-300 group">
                <div class="flex items-center justify-between mb-4">
                    <div class="h-12 w-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="text-slate-400 font-medium text-xs tracking-wider uppercase">On Progress</span>
                </div>
                <div>
                    <p class="text-4xl font-black text-slate-900 leading-none">{{ number_format($stats['on_progress']) }}</p>
                    @php $progressPercent = $stats['total'] > 0 ? round(($stats['on_progress'] / $stats['total']) * 100) : 0; @endphp
                    <div class="mt-4">
                        <div class="flex items-center justify-between text-xs font-semibold mb-1">
                            <span class="text-amber-600">{{ $progressPercent }}% dari total</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                            <div class="bg-amber-500 h-1.5 rounded-full transition-all duration-1000" style="width: {{ $progressPercent }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Terkendala --}}
            <div class="bg-white rounded-[12px] shadow-sm border border-slate-100 p-6 hover:shadow-md transition-all duration-300 group">
                <div class="flex items-center justify-between mb-4">
                    <div class="h-12 w-12 {{ $stats['terkendala'] > 0 ? 'bg-red-50 text-red-600' : 'bg-slate-50 text-slate-400' }} rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <span class="text-slate-400 font-medium text-xs tracking-wider uppercase">Terkendala</span>
                </div>
                <div>
                    <p class="text-4xl font-black {{ $stats['terkendala'] > 0 ? 'text-red-600' : 'text-slate-900' }} leading-none">{{ number_format($stats['terkendala']) }}</p>
                    <p class="mt-2 text-sm font-medium {{ $stats['terkendala'] > 0 ? 'text-red-500' : 'text-slate-500' }}">
                        {{ $stats['terkendala'] > 0 ? 'Perlu tindakan segera' : 'Kondisi aman' }}
                    </p>
                </div>
            </div>

            {{-- Selesai --}}
            <div class="bg-white rounded-[12px] shadow-sm border border-slate-100 p-6 hover:shadow-md transition-all duration-300 group">
                <div class="flex items-center justify-between mb-4">
                    <div class="h-12 w-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span class="text-slate-400 font-medium text-xs tracking-wider uppercase">Selesai</span>
                </div>
                <div>
                    <p class="text-4xl font-black text-slate-900 leading-none">{{ number_format($stats['selesai']) }}</p>
                    @php $completionRate = $stats['total'] > 0 ? round(($stats['selesai'] / $stats['total']) * 100) : 0; @endphp
                    <p class="mt-2 text-sm text-emerald-600 font-bold">{{ $completionRate }}% Completion Rate</p>
                </div>
            </div>
        </div>

        {{-- Aging Status Row (High Urgency) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            {{-- On Track --}}
            <div class="relative overflow-hidden rounded-[16px] bg-gradient-to-br from-emerald-500 to-emerald-600 p-6 shadow-lg shadow-emerald-200 hover:-translate-y-1 transition-all duration-300">
                <div class="relative z-10 flex flex-col h-full justify-between min-h-[100px]">
                    <div>
                        <p class="text-emerald-100 text-xs font-bold uppercase tracking-widest">On Track</p>
                        <p class="mt-1 text-4xl font-black text-white leading-tight">{{ number_format($stats['on_track']) }}</p>
                    </div>
                    <p class="text-emerald-50 text-sm font-semibold flex items-center">
                        <svg class="h-4 w-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Tepat Waktu
                    </p>
                </div>
                <div class="absolute -right-4 -bottom-4 opacity-20 transform rotate-12">
                    <svg class="h-32 w-32 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                </div>
            </div>

            {{-- Warning --}}
            <div class="relative overflow-hidden rounded-[16px] bg-gradient-to-br from-amber-400 to-amber-500 p-6 shadow-lg shadow-amber-200 hover:-translate-y-1 transition-all duration-300">
                <div class="relative z-10 flex flex-col h-full justify-between min-h-[100px]">
                    <div>
                        <p class="text-amber-50 text-xs font-bold uppercase tracking-widest">Warning</p>
                        <p class="mt-1 text-4xl font-black text-white leading-tight">{{ number_format($stats['warning']) }}</p>
                    </div>
                    <p class="text-amber-50 text-sm font-semibold flex items-center">
                        <svg class="h-4 w-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        Mendekati Deadline
                    </p>
                </div>
                <div class="absolute -right-4 -bottom-4 opacity-20 transform rotate-12">
                    <svg class="h-32 w-32 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>
                </div>
            </div>

            {{-- Critical --}}
            <div class="relative overflow-hidden rounded-[16px] bg-gradient-to-br from-orange-500 to-orange-600 p-6 shadow-lg shadow-orange-200 hover:-translate-y-1 transition-all duration-300">
                <div class="relative z-10 flex flex-col h-full justify-between min-h-[100px]">
                    <div>
                        <p class="text-orange-50 text-xs font-bold uppercase tracking-widest">Critical</p>
                        <p class="mt-1 text-4xl font-black text-white leading-tight">{{ number_format($stats['critical']) }}</p>
                    </div>
                    <p class="text-orange-50 text-sm font-semibold flex items-center">
                        <svg class="h-4 w-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        Melebihi Target
                    </p>
                </div>
                <div class="absolute -right-4 -bottom-4 opacity-20 transform rotate-12">
                    <svg class="h-32 w-32 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                </div>
            </div>

            {{-- Overdue --}}
            <div class="relative overflow-hidden rounded-[16px] bg-gradient-to-br from-red-600 to-red-700 p-6 shadow-lg shadow-red-200 hover:-translate-y-1 transition-all duration-300">
                <div class="relative z-10 flex flex-col h-full justify-between min-h-[100px]">
                    <div>
                        <p class="text-red-100 text-xs font-bold uppercase tracking-widest">Overdue</p>
                        <p class="mt-1 text-4xl font-black text-white leading-tight">{{ number_format($stats['overdue']) }}</p>
                    </div>
                    <p class="text-red-50 text-sm font-semibold flex items-center">
                        <svg class="h-4 w-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                        Sangat Terlambat
                    </p>
                </div>
                <div class="absolute -right-4 -bottom-4 opacity-20 transform rotate-12">
                    <svg class="h-32 w-32 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.47 2 2 6.47 2 12s4.47 10 10 10 10-4.47 10-10S17.53 2 12 2zm5 13.59L15.59 17 12 13.41 8.41 17 7 15.59 10.59 12 7 8.41 8.41 7 12 10.59 15.59 7 17 8.41 13.41 12 17 15.59z"/></svg>
                </div>
            </div>
        </div>

        {{-- ─── Panel Konfigurasi Threshold Aging (Admin: Edit | Semua: Lihat) ─── --}}
        @if(session('aging_saved'))
        <div class="mb-6 flex items-center gap-3 px-5 py-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold"
             x-data x-init="setTimeout(() => $el.remove(), 4000)">
            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            {{ session('aging_saved') }}
        </div>
        @endif

        <div x-data="{ openAgingModal: false }" class="mb-10">
            <div class="bg-white rounded-[16px] shadow-sm border border-slate-100 p-6">
                <div class="flex items-center justify-between mb-5">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Konfigurasi Threshold Aging</h3>
                            <p class="text-xs text-slate-400 font-medium mt-0.5">Batas hari penentu level monitoring proyek</p>
                        </div>
                    </div>
                    @if(Auth::user()->role === 'Admin')
                    <button @click="openAgingModal = true"
                            class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-sm shadow-blue-200 transition-all duration-150">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit Threshold
                    </button>
                    @endif
                </div>

                {{-- Threshold display grid --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="flex items-center gap-3 p-3.5 rounded-xl bg-emerald-50 border border-emerald-100">
                        <span class="w-3 h-3 rounded-full bg-emerald-500 flex-shrink-0"></span>
                        <div>
                            <p class="text-[10px] font-black text-emerald-600 uppercase tracking-widest">On Track</p>
                            <p class="text-sm font-bold text-slate-800 mt-0.5">≤ {{ $agingSettings->warning_days }} hari</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 p-3.5 rounded-xl bg-amber-50 border border-amber-100">
                        <span class="w-3 h-3 rounded-full bg-amber-400 flex-shrink-0"></span>
                        <div>
                            <p class="text-[10px] font-black text-amber-600 uppercase tracking-widest">Warning</p>
                            <p class="text-sm font-bold text-slate-800 mt-0.5">{{ $agingSettings->warning_days + 1 }}–{{ $agingSettings->critical_days }} hari</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 p-3.5 rounded-xl bg-orange-50 border border-orange-100">
                        <span class="w-3 h-3 rounded-full bg-orange-500 flex-shrink-0"></span>
                        <div>
                            <p class="text-[10px] font-black text-orange-600 uppercase tracking-widest">Critical</p>
                            <p class="text-sm font-bold text-slate-800 mt-0.5">{{ $agingSettings->critical_days + 1 }}–{{ $agingSettings->overdue_days }} hari</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 p-3.5 rounded-xl bg-red-50 border border-red-100">
                        <span class="w-3 h-3 rounded-full bg-red-600 flex-shrink-0"></span>
                        <div>
                            <p class="text-[10px] font-black text-red-600 uppercase tracking-widest">Overdue</p>
                            <p class="text-sm font-bold text-slate-800 mt-0.5">> {{ $agingSettings->overdue_days }} hari</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Modal Edit Threshold (Admin only) --}}
            @if(Auth::user()->role === 'Admin')
            <div x-show="openAgingModal"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
                 style="display: none;"
                 @keydown.escape.window="openAgingModal = false">

                <div @click.outside="openAgingModal = false"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">

                    {{-- Modal Header --}}
                    <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Edit Threshold Aging</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Ubah batas hari setiap level monitoring</p>
                        </div>
                        <button @click="openAgingModal = false"
                                class="p-2 hover:bg-slate-100 rounded-lg transition-colors text-slate-400 hover:text-slate-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    {{-- Form --}}
                    <form method="POST" action="{{ route('admin.aging-settings.update') }}" class="px-6 py-6 space-y-4">
                        @csrf

                        {{-- Validation Errors --}}
                        @if($errors->any())
                        <div class="flex items-start gap-2 p-3 bg-red-50 border border-red-200 rounded-xl text-xs text-red-700">
                            <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <ul class="space-y-0.5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        {{-- Warning Days --}}
                        <div>
                            <label for="warning_days" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                                <span class="inline-block w-2.5 h-2.5 rounded-full bg-emerald-500 mr-1.5"></span>
                                Batas On Track → Warning (hari)
                            </label>
                            <input type="number" id="warning_days" name="warning_days" min="1"
                                   value="{{ old('warning_days', $agingSettings->warning_days) }}"
                                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-700 font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                            <p class="mt-1 text-[11px] text-slate-400">Proyek ≤ nilai ini diklasifikasikan On Track (hijau)</p>
                        </div>

                        {{-- Critical Days --}}
                        <div>
                            <label for="critical_days" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                                <span class="inline-block w-2.5 h-2.5 rounded-full bg-amber-400 mr-1.5"></span>
                                Batas Warning → Critical (hari)
                            </label>
                            <input type="number" id="critical_days" name="critical_days" min="2"
                                   value="{{ old('critical_days', $agingSettings->critical_days) }}"
                                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-700 font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                            <p class="mt-1 text-[11px] text-slate-400">Proyek di atas Warning sampai nilai ini diklasifikasikan Warning (kuning)</p>
                        </div>

                        {{-- Overdue Days --}}
                        <div>
                            <label for="overdue_days" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                                <span class="inline-block w-2.5 h-2.5 rounded-full bg-orange-500 mr-1.5"></span>
                                Batas Critical → Overdue (hari)
                            </label>
                            <input type="number" id="overdue_days" name="overdue_days" min="3"
                                   value="{{ old('overdue_days', $agingSettings->overdue_days) }}"
                                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-700 font-semibold focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                            <p class="mt-1 text-[11px] text-slate-400">Proyek di atas nilai ini diklasifikasikan Overdue (merah)</p>
                        </div>

                        {{-- Info note --}}
                        <div class="flex items-start gap-2 p-3 bg-blue-50 border border-blue-100 rounded-xl text-xs text-blue-700">
                            <svg class="w-4 h-4 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Perubahan berlaku segera ke seluruh tampilan proyek dan laporan PDF.
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center justify-end gap-3 pt-2">
                            <button type="button" @click="openAgingModal = false"
                                    class="px-5 py-2.5 text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition">
                                Batal
                            </button>
                            <button type="submit"
                                    class="px-5 py-2.5 text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-xl shadow-sm shadow-blue-200 transition">
                                Simpan Konfigurasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @endif
        </div>

        {{-- Data Visualization Row --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-10">
            {{-- Status Distribution --}}
            <div class="bg-white rounded-[16px] shadow-sm border border-slate-100 p-8 flex flex-col h-full">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Distribusi Status Proyek</h3>
                        <p class="text-xs font-semibold text-slate-400 mt-0.5 uppercase tracking-wide">Real-time Overview</p>
                    </div>
                    <div class="h-8 w-8 bg-slate-50 rounded-lg flex items-center justify-center">
                        <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                    </div>
                </div>
                <div class="flex-1 flex items-center justify-center min-h-[280px] relative">
                    <canvas id="statusChart"></canvas>
                    <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none mt-[-20px]">
                        <span class="text-4xl font-black text-slate-900 leading-none">{{ $stats['total'] }}</span>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mt-2">Total</span>
                    </div>
                </div>
            </div>

            {{-- Aging Level Distribution --}}
            <div class="bg-white rounded-[16px] shadow-sm border border-slate-100 p-8 flex flex-col h-full">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Distribusi Level Aging</h3>
                        <p class="text-xs font-semibold text-slate-400 mt-0.5 uppercase tracking-wide">Active Projects Only</p>
                    </div>
                    <div class="h-8 w-8 bg-slate-50 rounded-lg flex items-center justify-center">
                        <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                @php
                    $agingTotal = $stats['on_track'] + $stats['warning'] + $stats['critical'] + $stats['overdue'];
                @endphp
                <div class="flex-1 flex items-center justify-center min-h-[280px] relative">
                    <canvas id="agingChart"></canvas>
                    <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none mt-[-20px]">
                        <span class="text-4xl font-black text-slate-900 leading-none">{{ $agingTotal }}</span>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mt-2">Active</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Detailed Analytics Row --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-10">
            {{-- Projects per PIC Sub Bidang --}}
            <div class="bg-white rounded-[16px] shadow-sm border border-slate-100 p-8">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Proyek per PIC Sub Bidang</h3>
                        <p class="text-xs font-semibold text-slate-400 mt-0.5 uppercase tracking-wide">Workload Distribution</p>
                    </div>
                </div>
                <div class="h-[350px]">
                    <canvas id="regionChart"></canvas>
                </div>
            </div>

            {{-- Constraints Distribution --}}
            <div class="bg-white rounded-[16px] shadow-sm border border-slate-100 p-8">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Analisis Kendala Proyek</h3>
                        <p class="text-xs font-semibold text-slate-400 mt-0.5 uppercase tracking-wide">Top Bottlenecks</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 xl:grid-cols-2 gap-8 items-center">
                    <div class="h-[220px] relative">
                        <canvas id="constraintChart"></canvas>
                    </div>
                    <div class="space-y-3">
                        @php $totalConstraints = $paConstraintData->sum(); @endphp
                        @forelse($paConstraintData->take(5) as $constraint => $count)
                            @php
                                $percentage = $totalConstraints > 0 ? round(($count / $totalConstraints) * 100) : 0;
                                $colors = ['bg-red-500', 'bg-orange-500', 'bg-amber-500', 'bg-yellow-500', 'bg-amber-200'];
                                $colorClass = $colors[$loop->index % count($colors)];
                            @endphp
                            <div class="flex items-center justify-between p-2.5 rounded-xl hover:bg-slate-50 transition-colors">
                                <div class="flex items-center gap-3 overflow-hidden">
                                    <div class="h-2.5 w-2.5 rounded-full {{ $colorClass }} flex-shrink-0"></div>
                                    <span class="text-xs font-bold text-slate-700 truncate" title="{{ $constraint }}">{{ $constraint }}</span>
                                </div>
                                <div class="flex items-center gap-4">
                                    <span class="text-xs font-black text-slate-900">{{ $count }}</span>
                                    <span class="text-[10px] font-bold text-slate-400 w-8 text-right">{{ $percentage }}%</span>
                                </div>
                            </div>
                        @empty
                            <div class="py-10 text-center">
                                <p class="text-sm text-slate-400 font-medium italic">Tidak ada data kendala</p>
                            </div>
                        @endforelse
                    </div>
                </div>
                @if($totalConstraints > 5)
                    <div class="mt-4 pt-4 border-t border-slate-50 text-center">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Showing Top 5 Constraints</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Urgent Action Tables --}}
        <div class="space-y-8">
            {{-- Oldest Projects Table --}}
            <div class="bg-white rounded-[16px] shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Proyek dengan Umur Tertinggi</h3>
                        <p class="text-sm font-medium text-slate-500 mt-0.5">Top 10 proyek dengan durasi aktivasi terlama</p>
                    </div>
                    <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-black bg-amber-50 text-amber-700 uppercase tracking-widest border border-amber-100">
                        {{ $oldestProjects->count() }} Projects Identified
                    </span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50/50">
                            <tr>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Project No.</th>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Customer & Product</th>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Region</th>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Status</th>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Umur (Hari)</th>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Level</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse($oldestProjects as $project)
                            <tr class="hover:bg-slate-50/50 transition-colors group">
                                <td class="px-8 py-5 whitespace-nowrap">
                                    <span class="text-sm font-black text-slate-900 group-hover:text-blue-600 transition-colors">{{ $project->project_number }}</span>
                                </td>
                                <td class="px-8 py-5">
                                    <div class="text-sm font-bold text-slate-900">{{ $project->customer_name }}</div>
                                    <div class="text-[11px] font-medium text-slate-500 mt-0.5">{{ $project->product_name }}</div>
                                </td>
                                <td class="px-8 py-5 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-lg text-[10px] font-black bg-slate-100 text-slate-600 uppercase tracking-wider">
                                        {{ $project->region->name ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-8 py-5 whitespace-nowrap">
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
                                <td class="px-8 py-5 whitespace-nowrap">
                                    <span class="text-sm font-black text-slate-900">{{ number_format($project->aging_days) }} <span class="text-[10px] font-bold text-slate-400 uppercase ml-1">Hari</span></span>
                                </td>
                                <td class="px-8 py-5 whitespace-nowrap">
                                    @php
                                        $levelColors = [
                                            'On Track' => 'bg-emerald-500 shadow-emerald-100',
                                            'Warning' => 'bg-amber-400 shadow-amber-100',
                                            'Critical' => 'bg-orange-500 shadow-orange-100',
                                            'Overdue' => 'bg-red-600 shadow-red-100'
                                        ];
                                        $levelClass = $levelColors[$project->aging_level] ?? 'bg-slate-400';
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-[10px] font-black text-white uppercase tracking-widest shadow-sm {{ $levelClass }}">
                                        {{ $project->aging_level }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-8 py-12 text-center text-sm font-bold text-slate-400 italic">Data tidak tersedia</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Overdue Projects Table --}}
            <div class="bg-white rounded-[16px] shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Proyek Overdue</h3>
                        <p class="text-sm font-medium text-slate-500 mt-0.5">Melewati estimasi target aktivasi</p>
                    </div>
                    <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-black bg-red-50 text-red-700 uppercase tracking-widest border border-red-100">
                        {{ $overdueProjects->count() }} Overdue Items
                    </span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50/50">
                            <tr>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Project No.</th>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Customer</th>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Target Activation</th>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Status</th>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Overdue</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse($overdueProjects as $index => $project)
                            <tr class="hover:bg-slate-50/50 transition-colors {{ $index < 3 ? 'bg-red-50/20' : '' }}">
                                <td class="px-8 py-5 whitespace-nowrap">
                                    <div class="flex items-center gap-4">
                                        @if($index < 3)
                                            <span class="h-6 w-6 flex items-center justify-center bg-red-600 text-white text-[10px] font-black rounded-full shadow-lg shadow-red-100">{{ $index + 1 }}</span>
                                        @endif
                                        <span class="text-sm font-black text-slate-900">{{ $project->project_number }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-5">
                                    <div class="text-sm font-bold text-slate-900">{{ $project->customer_name }}</div>
                                    <div class="text-[11px] font-medium text-slate-500 mt-0.5">{{ $project->product_name }}</div>
                                </td>
                                <td class="px-8 py-5 whitespace-nowrap text-sm font-bold text-slate-700">
                                    {{ $project->target_activation?->format('d M Y') ?? '-' }}
                                </td>
                                <td class="px-8 py-5 whitespace-nowrap">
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
                                <td class="px-8 py-5 whitespace-nowrap">
                                    <div class="flex items-center text-red-600">
                                        <span class="text-sm font-black">{{ number_format($project->overdue_days) }}</span>
                                        <span class="text-[10px] font-bold uppercase ml-1.5 tracking-tighter">Hari Terlambat</span>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-8 py-16 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="h-16 w-16 bg-emerald-50 rounded-full flex items-center justify-center mb-4 border border-emerald-100">
                                            <svg class="h-8 w-8 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </div>
                                        <p class="text-lg font-bold text-slate-900">Great Job!</p>
                                        <p class="text-sm font-medium text-slate-400 mt-1">No overdue projects found. All activations are on schedule.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- === Manager Panel: Anomali Audit Trail === --}}
        @if(Auth::user()->isManager())
        <div class="space-y-8 mt-10">
            {{-- Panel Anomali --}}
            <div class="bg-white rounded-[16px] shadow-sm border border-red-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-red-100 bg-red-50/30">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 bg-red-100 rounded-xl flex items-center justify-center">
                            <svg class="h-5 w-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">Panel Anomali Audit Trail</h3>
                            <p class="text-sm text-slate-500">Proyek dengan Kendala PA kosong atau Target RFS tidak terisi — atribusi identitas lengkap</p>
                        </div>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50/50">
                            <tr>
                                <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">IDPA</th>
                                <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">KPNODE</th>
                                <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Nama PTL</th>
                                <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Kendala PA</th>
                                <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Target RFS</th>
                                <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Aging</th>
                                <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Terakhir Diubah</th>
                                <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Oleh</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($anomaliProjects as $ap)
                            <tr class="hover:bg-red-50/30 transition-colors">
                                <td class="px-6 py-4 text-sm font-bold text-slate-900">{{ $ap['project_number'] }}</td>
                                <td class="px-6 py-4 text-xs font-bold text-slate-600">{{ $ap['pic_sub_bidang'] }}</td>
                                <td class="px-6 py-4 text-sm text-slate-700">{{ $ap['ptl_name'] }}</td>
                                <td class="px-6 py-4">
                                    @if(empty($ap['pa_constraint']))
                                    <span class="px-2 py-1 rounded text-[10px] font-black bg-red-100 text-red-700 uppercase">NULL</span>
                                    @else
                                    <span class="text-sm text-slate-700">{{ $ap['pa_constraint'] }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if(empty($ap['target_rfs']))
                                    <span class="px-2 py-1 rounded text-[10px] font-black bg-amber-100 text-amber-700 uppercase">Belum Diisi</span>
                                    @else
                                    <span class="text-sm text-slate-700">{{ $ap['target_rfs'] }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm font-bold text-slate-900">{{ $ap['aging_days'] }} hari</td>
                                <td class="px-6 py-4 text-xs text-slate-500">{{ $ap['updated_at'] ?? '-' }}</td>
                                <td class="px-6 py-4 text-xs text-slate-600">{{ $ap['updated_by_name'] }} (ID:{{ $ap['updated_by_id'] ?? '-' }})</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="px-8 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="h-12 w-12 bg-emerald-50 rounded-full flex items-center justify-center mb-3">
                                            <svg class="h-6 w-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </div>
                                        <p class="text-sm font-bold text-slate-700">Tidak ada anomali terdeteksi</p>
                                        <p class="text-xs text-slate-400 mt-1">Semua proyek memiliki Kendala PA dan Target RFS yang terisi.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Chart.defaults.font.family = "'Inter', sans-serif";
        Chart.defaults.color = '#94A3B8';
        Chart.defaults.plugins.tooltip.padding = 12;
        Chart.defaults.plugins.tooltip.cornerRadius = 8;
        Chart.defaults.plugins.tooltip.titleFont = { size: 12, weight: 'bold' };
        Chart.defaults.plugins.tooltip.bodyFont = { size: 12 };

        // Status Chart
        const statusCtx = document.getElementById('statusChart');
        if (statusCtx) {
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['On Progress', 'Terkendala', 'Selesai'],
                    datasets: [{
                        data: [{{ $statusData['On Progress'] ?? 0 }}, {{ $statusData['Terkendala'] ?? 0 }}, {{ $statusData['Selesai'] ?? 0 }}],
                        backgroundColor: ['#F59E0B', '#EF4444', '#10B981'],
                        borderWidth: 8,
                        borderColor: '#ffffff',
                        hoverOffset: 15,
                        borderRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '82%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                pointStyle: 'circle',
                                padding: 25,
                                font: { size: 11, weight: 'bold' },
                                color: '#64748B'
                            }
                        }
                    }
                }
            });
        }

        // Aging Chart
        const agingCtx = document.getElementById('agingChart');
        if (agingCtx) {
            new Chart(agingCtx, {
                type: 'doughnut',
                data: {
                    labels: ['On Track', 'Warning', 'Critical', 'Overdue'],
                    datasets: [{
                        data: [
                            {{ $stats['on_track'] ?? 0 }},
                            {{ $stats['warning'] ?? 0 }},
                            {{ $stats['critical'] ?? 0 }},
                            {{ $stats['overdue'] ?? 0 }}
                        ],
                        backgroundColor: ['#10B981', '#F59E0B', '#F97316', '#EF4444'],
                        borderWidth: 8,
                        borderColor: '#ffffff',
                        hoverOffset: 15,
                        borderRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '82%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                pointStyle: 'circle',
                                padding: 25,
                                font: { size: 11, weight: 'bold' },
                                color: '#64748B'
                            }
                        }
                    }
                }
            });
        }

        // PIC Sub Bidang Chart
        const regionCtx = document.getElementById('regionChart');
        if (regionCtx) {
            new Chart(regionCtx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($picSubBidangData->keys()->toArray()) !!},
                    datasets: [{
                        label: 'Total Projects',
                        data: {!! json_encode($picSubBidangData->values()->toArray()) !!},
                        backgroundColor: '#3B82F6',
                        hoverBackgroundColor: '#2563EB',
                        borderRadius: 8,
                        barThickness: 32
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'y',
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { font: { weight: 'bold' } }
                        },
                        y: {
                            grid: { color: '#F1F5F9' },
                            ticks: { font: { weight: 'bold' } }
                        }
                    }
                }
            });
        }

        // Constraint Chart
        const constraintCtx = document.getElementById('constraintChart');
        if (constraintCtx) {
            const constraintValues = {!! json_encode($paConstraintData->values()->toArray()) !!};
            new Chart(constraintCtx, {
                type: 'doughnut',
                data: {
                    labels: {!! json_encode($paConstraintData->keys()->toArray()) !!},
                    datasets: [{
                        data: constraintValues,
                        backgroundColor: ['#EF4444', '#F97316', '#F59E0B', '#EAB308', '#ffec4e'],
                        borderWidth: 4,
                        borderColor: '#ffffff',
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        }
    });
</script>
@endpush
@endsection
