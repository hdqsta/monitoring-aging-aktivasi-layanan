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
            <a href="{{ route('projects.index') }}" class="block bg-white rounded-[12px] shadow-sm border border-slate-100 p-6 hover:shadow-md transition-all duration-300 group">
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
                    <p class="mt-2 text-sm text-slate-500 font-medium font-inter">Seluruh data tercatat</p>
                </div>
            </a>

            {{-- On Progress --}}
            <a href="{{ route('projects.index', ['status' => 'On Progress']) }}" class="block bg-white rounded-[12px] shadow-sm border border-slate-100 p-6 hover:shadow-md transition-all duration-300 group">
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
            </a>

            {{-- Terkendala --}}
            <a href="{{ route('projects.index', ['status' => 'Terkendala']) }}" class="block bg-white rounded-[12px] shadow-sm border border-slate-100 p-6 hover:shadow-md transition-all duration-300 group">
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
            </a>

            {{-- Selesai --}}
            <a href="{{ route('projects.index', ['status' => 'Selesai']) }}" class="block bg-white rounded-[12px] shadow-sm border border-slate-100 p-6 hover:shadow-md transition-all duration-300 group">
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
            </a>
        </div>

        {{-- Aging Status Row (High Urgency) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            {{-- On Track --}}
            <a href="{{ route('projects.index', ['aging_level' => 'On Track']) }}" class="block relative overflow-hidden rounded-[16px] bg-gradient-to-br from-emerald-500 to-emerald-600 p-6 shadow-lg shadow-emerald-200 hover:-translate-y-1 hover:shadow-xl transition-all duration-300">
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
            </a>

            {{-- Warning --}}
            <a href="{{ route('projects.index', ['aging_level' => 'Warning']) }}" class="block relative overflow-hidden rounded-[16px] bg-gradient-to-br from-amber-400 to-amber-500 p-6 shadow-lg shadow-amber-200 hover:-translate-y-1 hover:shadow-xl transition-all duration-300">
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
            </a>

            {{-- Critical --}}
            <a href="{{ route('projects.index', ['aging_level' => 'Critical']) }}" class="block relative overflow-hidden rounded-[16px] bg-gradient-to-br from-orange-500 to-orange-600 p-6 shadow-lg shadow-orange-200 hover:-translate-y-1 hover:shadow-xl transition-all duration-300">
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
            </a>

            {{-- Overdue --}}
            <a href="{{ route('projects.index', ['aging_level' => 'Overdue']) }}" class="block relative overflow-hidden rounded-[16px] bg-gradient-to-br from-red-600 to-red-700 p-6 shadow-lg shadow-red-200 hover:-translate-y-1 hover:shadow-xl transition-all duration-300">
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
            </a>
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
        <div class="grid grid-cols-1 {{ Auth::user()->isPTL() ? '' : 'lg:grid-cols-2' }} gap-8 mb-10">
            {{-- Projects per PIC Sub Bidang --}}
            @if(!Auth::user()->isPTL())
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
            @endif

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
                                    @php
                                        $canUpdate = Auth::user()->can('update', $project);
                                        $url = $canUpdate 
                                            ? route('projects.progress.form', $project) 
                                            : (Auth::user()->isManager() ? route('executive.projects.show', $project) : route('projects.show', $project));
                                    @endphp
                                    <a href="{{ $url }}" class="text-sm font-black text-slate-900 hover:text-blue-600 transition-colors">
                                        {{ $project->project_number }}
                                    </a>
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
                        <h3 class="text-lg font-bold text-slate-900">Proyek Lewat Target</h3>
                        <p class="text-sm font-medium text-slate-500 mt-0.5">Melewati estimasi target aktivasi</p>
                    </div>
                    <a href="{{ route('projects.index', ['rfs_status' => 'overdue']) }}" class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-black bg-red-50 text-red-700 hover:bg-red-100 hover:text-red-800 transition uppercase tracking-widest border border-red-100 shadow-sm">
                        {{ $overdueProjects->count() }} Proyek Terlambat
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50/50">
                            <tr>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Project No.</th>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Customer & Product</th>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Target Activation</th>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Status</th>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Keterlambatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse($overdueProjects as $index => $project)
                            <tr class="hover:bg-slate-50/50 transition-colors {{ $index < 3 ? 'bg-red-50/20' : '' }}">
                                <td class="px-8 py-5 whitespace-nowrap">
                                    @php
                                        $canUpdate = Auth::user()->can('update', $project);
                                        $url = $canUpdate 
                                            ? route('projects.progress.form', $project) 
                                            : (Auth::user()->isManager() ? route('executive.projects.show', $project) : route('projects.show', $project));
                                    @endphp
                                    <div class="flex items-center gap-4">
                                        @if($index < 3)
                                            <span class="h-6 w-6 flex items-center justify-center bg-red-600 text-white text-[10px] font-black rounded-full shadow-lg shadow-red-100">{{ $index + 1 }}</span>
                                        @endif
                                        <a href="{{ $url }}" class="text-sm font-black text-slate-900 hover:text-blue-600 transition-colors">
                                            {{ $project->project_number }}
                                        </a>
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
        <div class="space-y-8 mt-10" x-data="managerEscalationHandler()">


            {{-- Ringkasan Eskalasi per PTL --}}
            <div class="bg-white rounded-[16px] shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50 cursor-pointer select-none flex items-center justify-between"
                     @click="showSummaryAnomali = !showSummaryAnomali">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 border border-blue-100">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">Ringkasan Eskalasi per PTL (Anomali)</h3>
                            <p class="text-sm text-slate-500">Kirim notifikasi peringatan sekaligus untuk semua proyek anomali dari masing-masing PTL</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold text-slate-400" x-text="showSummaryAnomali ? 'Sembunyikan' : 'Tampilkan'"></span>
                        <svg class="h-5 w-5 text-slate-400 transition-transform duration-200" :class="showSummaryAnomali ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
                <div class="overflow-x-auto" x-show="showSummaryAnomali" x-transition>
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50/50">
                            <tr>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Nama PTL</th>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Email</th>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Jumlah Anomali</th>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Aksi Eskalasi Massal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse($anomaliByPtl as $ptl)
                            <tr class="hover:bg-slate-50/30 transition-colors">
                                <td class="px-8 py-4 text-sm font-bold text-slate-900">{{ $ptl['ptl_name'] }}</td>
                                <td class="px-8 py-4 text-sm text-slate-500">{{ $ptl['ptl_email'] }}</td>
                                <td class="px-8 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-black bg-red-100 text-red-700">
                                        {{ $ptl['count'] }} Proyek
                                    </span>
                                </td>
                                <td class="px-8 py-4 whitespace-nowrap">
                                    <button @click="escalatePtl({{ $ptl['ptl_id'] }}, '{{ $ptl['ptl_name'] }}', 'anomali')"
                                            :disabled="loadingEscalation"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white disabled:bg-slate-300 rounded-lg text-xs font-bold transition shadow-sm">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                        </svg>
                                        Eskalasi Web
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-8 py-8 text-center text-sm font-bold text-slate-400 italic">Tidak ada data eskalasi per PTL</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Ringkasan Eskalasi Keterlambatan per PTL --}}
            <div class="bg-white rounded-[16px] shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-100 bg-slate-50/50 cursor-pointer select-none flex items-center justify-between"
                     @click="showSummaryKeterlambatan = !showSummaryKeterlambatan">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 bg-amber-50 rounded-xl flex items-center justify-center text-amber-600 border border-amber-100">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">Ringkasan Eskalasi Keterlambatan per PTL</h3>
                            <p class="text-sm text-slate-500">Kirim notifikasi peringatan sekaligus untuk semua proyek terlambat (Overdue/Lewat RFS) dari masing-masing PTL</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-semibold text-slate-400" x-text="showSummaryKeterlambatan ? 'Sembunyikan' : 'Tampilkan'"></span>
                        <svg class="h-5 w-5 text-slate-400 transition-transform duration-200" :class="showSummaryKeterlambatan ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
                <div class="overflow-x-auto" x-show="showSummaryKeterlambatan" x-transition>
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50/50">
                            <tr>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Nama PTL</th>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Email</th>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Jumlah Keterlambatan</th>
                                <th class="px-8 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Aksi Eskalasi Massal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse($overdueRfsByPtl as $ptl)
                            <tr class="hover:bg-slate-50/30 transition-colors">
                                <td class="px-8 py-4 text-sm font-bold text-slate-900">{{ $ptl['ptl_name'] }}</td>
                                <td class="px-8 py-4 text-sm text-slate-500">{{ $ptl['ptl_email'] }}</td>
                                <td class="px-8 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-black bg-red-100 text-red-700">
                                        {{ $ptl['count'] }} Proyek
                                    </span>
                                </td>
                                <td class="px-8 py-4 whitespace-nowrap">
                                    <button @click="escalatePtl({{ $ptl['ptl_id'] }}, '{{ $ptl['ptl_name'] }}', 'overdue')"
                                            :disabled="loadingEscalation"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-600 hover:bg-amber-700 text-white disabled:bg-slate-300 rounded-lg text-xs font-bold transition shadow-sm">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                        </svg>
                                        Eskalasi Web
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-8 py-8 text-center text-sm font-bold text-slate-400 italic">Tidak ada data eskalasi per PTL</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Panel Anomali --}}
            <div class="bg-white rounded-[16px] shadow-sm border border-red-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-red-100 bg-red-50/30 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 cursor-pointer select-none"
                     @click="showPanelAnomali = !showPanelAnomali">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 bg-red-100 rounded-xl flex items-center justify-center">
                            <svg class="h-5 w-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-lg font-bold text-slate-900">Panel Anomali Audit Trail</h3>
                                <svg class="h-5 w-5 text-slate-400 transition-transform duration-200" :class="showPanelAnomali ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                            <p class="text-sm text-slate-500">Proyek dengan Kendala PA kosong atau Target RFS tidak terisi — atribusi identitas lengkap</p>
                        </div>
                    </div>

                    {{-- Dropdown Limit & Counter --}}
                    <div @click.stop class="flex items-center gap-4 bg-slate-50 px-4 py-2 rounded-xl border border-slate-100 self-start sm:self-auto">
                        <div class="text-xs font-semibold text-slate-600">
                            Menampilkan <span class="font-bold text-blue-600" x-text="limitAnomali === 'all' ? {{ $anomaliProjects->count() }} : Math.min(limitAnomali, {{ $anomaliProjects->count() }})"></span> dari <span class="font-bold text-slate-900">{{ $anomaliProjects->count() }}</span> Proyek
                        </div>
                        <div class="h-4 w-px bg-slate-200"></div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-semibold text-slate-500">Tampilkan:</span>
                            <select x-model="limitAnomali" class="text-xs font-bold text-slate-700 bg-white border border-slate-200 rounded-lg px-2 py-1 focus:ring-blue-500 focus:border-blue-500 cursor-pointer">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="all">Semua</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="overflow-x-auto" x-show="showPanelAnomali" x-transition>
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
                                <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($anomaliProjects as $ap)
                            <tr class="hover:bg-red-50/30 transition-colors" x-show="limitAnomali === 'all' || {{ $loop->index }} < limitAnomali">
                                <td class="px-6 py-4 text-sm font-bold text-slate-900">
                                    <a href="{{ route('executive.projects.show', $ap->id) }}" class="hover:text-blue-600 transition-colors">
                                        {{ $ap['project_number'] }}
                                    </a>
                                </td>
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
                                <td class="px-6 py-4 text-xs whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('executive.projects.show', $ap->id) }}" 
                                           class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-[10px] font-black uppercase tracking-wider transition">
                                            Detail
                                        </a>
                                        <button @click="escalateProject({{ $ap->id }}, '{{ $ap->project_number }}')"
                                                :disabled="loadingEscalation"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-blue-50 text-blue-700 hover:bg-blue-100 disabled:bg-slate-300 rounded-lg text-[10px] font-black uppercase tracking-wider border border-blue-200 transition">
                                            Eskalasi Web
                                        </button>
                                        @php
                                            $reasons = [];
                                            if (empty($ap->pa_constraint)) {
                                                $reasons[] = 'Kendala PA Kosong';
                                            }
                                            if (empty($ap->target_rfs)) {
                                                $reasons[] = 'Target RFS Kosong';
                                            }
                                            $reasonStr = implode(' dan ', $reasons);
                                            $waMessage = "Halo PTL " . ($ap->ptl_name ?? 'Rekan PTL') . ", mohon periksa proyek SIMONA dengan IDPA #" . $ap->project_number . " (" . $ap->customer_name . "). Proyek ini terdeteksi memiliki anomali: " . $reasonStr . ". Mohon segera lengkapi datanya di aplikasi. Terima kasih.";
                                            $waUrl = "https://api.whatsapp.com/send?text=" . urlencode($waMessage);
                                        @endphp
                                        <a href="{{ $waUrl }}" target="_blank" style="display:none !important;"
                                           class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 rounded-lg text-[10px] font-black uppercase tracking-wider border border-emerald-200 transition"
                                           title="Kirim pesan eskalasi via WhatsApp">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.458L0 24zm6.59-4.846c1.6.95 3.167 1.448 4.767 1.449 5.481 0 9.938-4.437 9.941-9.887.002-2.64-1.019-5.123-2.877-6.986-1.857-1.862-4.329-2.887-6.974-2.888-5.487 0-9.948 4.439-9.952 9.89-.001 1.702.459 3.361 1.329 4.815l-1.003 3.666 3.769-.984zm11.233-6.273c-.294-.148-1.743-.86-2.012-.958-.269-.098-.465-.148-.66.148-.196.294-.757.958-.929 1.15-.172.196-.343.221-.637.074-.294-.148-1.241-.458-2.365-1.462-.873-.779-1.463-1.741-1.635-2.036-.172-.294-.018-.454.129-.601.133-.132.294-.343.441-.515.148-.172.196-.294.294-.49.098-.196.049-.368-.025-.515-.074-.148-.66-1.59-.905-2.18-.239-.575-.483-.497-.66-.506-.171-.008-.367-.01-.563-.01-.196 0-.515.074-.784.368-.269.294-1.029 1.006-1.029 2.453 0 1.448 1.054 2.846 1.201 3.042.147.196 2.074 3.167 5.025 4.44.702.303 1.25.484 1.677.62.705.224 1.347.193 1.854.117.565-.086 1.743-.711 1.987-1.396.244-.686.244-1.274.172-1.397-.073-.124-.269-.196-.563-.344z" />
                                            </svg>
                                            Eskalasi
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="px-8 py-12 text-center">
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

            {{-- Panel Eskalasi Keterlambatan (Overdue & Lewat RFS) --}}
            <div class="bg-white rounded-[16px] shadow-sm border border-red-100 overflow-hidden">
                <div class="px-8 py-6 border-b border-red-100 bg-gradient-to-r from-red-50/50 to-amber-50/30 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 cursor-pointer select-none"
                     @click="showPanelKeterlambatan = !showPanelKeterlambatan">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 bg-amber-50 rounded-xl flex items-center justify-center text-amber-600 border border-amber-100">
                            <svg class="h-5 w-5 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-lg font-bold text-slate-900">Panel Eskalasi Keterlambatan (Overdue & Lewat RFS)</h3>
                                <svg class="h-5 w-5 text-slate-400 transition-transform duration-200" :class="showPanelKeterlambatan ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                            <p class="text-sm text-slate-500">Proyek-proyek aktif yang telah melewati target aktivasi atau target RFS</p>
                        </div>
                    </div>

                    {{-- Dropdown Limit & Counter --}}
                    <div @click.stop class="flex items-center gap-4 bg-slate-50 px-4 py-2 rounded-xl border border-slate-100 self-start sm:self-auto">
                        <div class="text-xs font-semibold text-slate-600">
                            Menampilkan <span class="font-bold text-blue-600" x-text="limitKeterlambatan === 'all' ? {{ $overdueRfsProjects->count() }} : Math.min(limitKeterlambatan, {{ $overdueRfsProjects->count() }})"></span> dari <span class="font-bold text-slate-900">{{ $overdueRfsProjects->count() }}</span> Proyek
                        </div>
                        <div class="h-4 w-px bg-slate-200"></div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-semibold text-slate-500">Tampilkan:</span>
                            <select x-model="limitKeterlambatan" class="text-xs font-bold text-slate-700 bg-white border border-slate-200 rounded-lg px-2 py-1 focus:ring-blue-500 focus:border-blue-500 cursor-pointer">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="all">Semua</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="overflow-x-auto" x-show="showPanelKeterlambatan" x-transition>
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50/50">
                            <tr>
                                <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">IDPA</th>
                                <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Pelanggan & Produk</th>
                                <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">KPNODE</th>
                                <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Nama PTL</th>
                                <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Target Aktivasi</th>
                                <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Target RFS</th>
                                <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Keterlambatan</th>
                                <th class="px-6 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($overdueRfsProjects as $op)
                            <tr class="hover:bg-red-50/30 transition-colors" x-show="limitKeterlambatan === 'all' || {{ $loop->index }} < limitKeterlambatan">
                                <td class="px-6 py-4 text-sm font-bold text-slate-900">
                                    <a href="{{ route('executive.projects.show', $op->id) }}" class="hover:text-blue-600 transition-colors">
                                        {{ $op->project_number }}
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-bold text-slate-900">{{ $op->customer_name }}</div>
                                    <div class="text-[11px] font-medium text-slate-500 mt-0.5">{{ $op->product_name }}</div>
                                </td>
                                <td class="px-6 py-4 text-xs font-bold text-slate-600">{{ $op->pic_sub_bidang }}</td>
                                <td class="px-6 py-4 text-sm text-slate-700">{{ $op->ptl_name }}</td>
                                <td class="px-6 py-4">
                                    @if($op->target_activation)
                                        @php
                                            $actOverdue = $op->target_activation->toDateString() < now()->timezone('Asia/Jakarta')->toDateString();
                                        @endphp
                                        <span class="text-sm {{ $actOverdue ? 'text-red-600 font-bold' : 'text-slate-700' }}">
                                            {{ $op->target_activation->format('d M Y') }}
                                        </span>
                                    @else
                                        <span class="text-sm text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if($op->target_rfs)
                                        @php
                                            $rfsOverdue = $op->target_rfs->toDateString() < now()->timezone('Asia/Jakarta')->toDateString();
                                        @endphp
                                        <span class="text-sm {{ $rfsOverdue ? 'text-red-600 font-bold' : 'text-slate-700' }}">
                                            {{ $op->target_rfs->format('d M Y') }}
                                        </span>
                                    @else
                                        <span class="text-sm text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $todayDate = now()->timezone('Asia/Jakarta');
                                        $daysLate = 0;
                                        $lateType = [];
                                        if ($op->target_activation && $op->target_activation < $todayDate) {
                                            $daysLate = max($daysLate, $op->target_activation->diffInDays($todayDate));
                                            $lateType[] = 'Aktivasi';
                                        }
                                        if ($op->target_rfs && $op->target_rfs < $todayDate) {
                                            $daysLate = max($daysLate, $op->target_rfs->diffInDays($todayDate));
                                            $lateType[] = 'RFS';
                                        }
                                        $lateTypeStr = implode(' & ', $lateType);
                                    @endphp
                                    @if($daysLate > 0)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-red-100 text-red-700">
                                            {{ round($daysLate) }} Hari ({{ $lateTypeStr }})
                                        </span>
                                    @else
                                        <span class="text-xs font-medium text-slate-500">On Schedule</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('executive.projects.show', $op->id) }}" 
                                           class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-[10px] font-black uppercase tracking-wider transition">
                                            Detail
                                        </a>
                                        <button @click="escalateProject({{ $op->id }}, '{{ $op->project_number }}')"
                                                :disabled="loadingEscalation"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-blue-50 text-blue-700 hover:bg-blue-100 disabled:bg-slate-300 rounded-lg text-[10px] font-black uppercase tracking-wider border border-blue-200 transition">
                                            Eskalasi Web
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="px-8 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="h-12 w-12 bg-emerald-50 rounded-full flex items-center justify-center mb-3">
                                            <svg class="h-6 w-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </div>
                                        <p class="text-sm font-bold text-slate-700">Tidak ada keterlambatan terdeteksi</p>
                                        <p class="text-xs text-slate-400 mt-1">Semua proyek berjalan sesuai dengan target aktivasi dan target RFS.</p>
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
<script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Chart.defaults.font.family = "'Inter', sans-serif";
        Chart.defaults.color = '#94A3B8';
        Chart.defaults.plugins.tooltip.padding = 12;
        Chart.defaults.plugins.tooltip.cornerRadius = 8;
        Chart.defaults.plugins.tooltip.titleFont = { size: 12, weight: 'bold' };
        Chart.defaults.plugins.tooltip.bodyFont = { size: 12 };
        Chart.defaults.plugins.tooltip.boxPadding = 8;
        // Chart.defaults.plugins.tooltip.usePointStyle = true;
        // Chart.defaults.plugins.tooltip.boxWidth = 8;
        // Chart.defaults.plugins.tooltip.boxHeight = 8;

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

@if(Auth::user()->isManager())
<script>
function managerEscalationHandler() {
    return {
        loadingEscalation: false,
        limitAnomali: 10,
        limitKeterlambatan: 10,
        showSummaryAnomali: false,
        showSummaryKeterlambatan: false,
        showPanelAnomali: false,
        showPanelKeterlambatan: false,
        showToast(msg, icon = 'success') {
            if (window.SwalToast) {
                window.SwalToast.fire({
                    icon: icon,
                    title: msg
                });
            } else {
                alert(msg);
            }
        },
        async escalatePtl(ptlId, ptlName, type = 'anomali') {
            const label = type === 'overdue' ? 'keterlambatan (overdue & lewat RFS)' : 'anomali';
            const result = await Swal.fire({
                title: 'Konfirmasi Eskalasi',
                text: `Kirim notifikasi eskalasi massal ${label} ke PTL ${ptlName}?`,
                input: 'textarea',
                inputPlaceholder: 'Tulis catatan eskalasi tambahan (opsional)...',
                inputAttributes: {
                    'aria-label': 'Tulis catatan eskalasi tambahan'
                },
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#2563EB',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Ya, Kirim!',
                cancelButtonText: 'Batal'
            });
            if (!result.isConfirmed) return;

            const notes = result.value || '';

            this.loadingEscalation = true;
            try {
                const response = await fetch(`/notifications/escalate-ptl/${ptlId}`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ notes: notes, type: type })
                });
                const data = await response.json();
                if (data.success) {
                    this.showToast(`Eskalasi massal ${label} berhasil dikirim ke PTL ${ptlName}`);
                } else {
                    this.showToast('Gagal: ' + (data.message || 'Terjadi kesalahan'), 'error');
                }
            } catch (error) {
                console.error(error);
                this.showToast('Terjadi kesalahan koneksi.', 'error');
            } finally {
                this.loadingEscalation = false;
            }
        },
        async escalateProject(projectId, projectNumber) {
            const result = await Swal.fire({
                title: 'Konfirmasi Eskalasi',
                text: `Kirim notifikasi eskalasi untuk Proyek #${projectNumber}?`,
                input: 'textarea',
                inputPlaceholder: 'Tulis catatan eskalasi tambahan (opsional)...',
                inputAttributes: {
                    'aria-label': 'Tulis catatan eskalasi tambahan'
                },
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#2563EB',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Ya, Kirim!',
                cancelButtonText: 'Batal'
            });
            if (!result.isConfirmed) return;

            const notes = result.value || '';

            this.loadingEscalation = true;
            try {
                const response = await fetch(`/projects/${projectId}/escalate-notification`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ notes: notes })
                });
                const data = await response.json();
                if (data.success) {
                    this.showToast(`Eskalasi proyek #${projectNumber} berhasil dikirim`);
                } else {
                    this.showToast('Gagal: ' + (data.message || 'Terjadi kesalahan'), 'error');
                }
            } catch (error) {
                console.error(error);
                this.showToast('Terjadi kesalahan koneksi.', 'error');
            } finally {
                this.loadingEscalation = false;
            }
        }
    };
}
</script>
@endif
@endpush
@endsection
