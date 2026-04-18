@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- Header Section --}}
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Dashboard Monitoring</h1>
                <p class="mt-1 text-sm text-gray-500">Ringkasan aktivasi layanan & aging proyek</p>
            </div>
            <div class="mt-4 sm:mt-0 flex items-center gap-3">
                <span class="text-xs text-gray-500">Last updated: {{ now()->format('d M Y H:i') }}</span>
                <a href="{{ route('projects.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg text-xs font-medium text-white hover:bg-blue-700 transition">
                    Lihat Semua Proyek
                    <svg class="ml-2 -mr-0.5 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        {{-- Primary Stats Cards --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            {{-- Total --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Total Proyek</p>
                        <p class="mt-2 text-3xl font-bold text-gray-900">{{ $stats['total'] }}</p>
                    </div>
                    <div class="h-12 w-12 bg-blue-50 rounded-xl flex items-center justify-center">
                        <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-xs">
                    <span class="text-gray-400">Seluruh proyek aktivasi</span>
                </div>
            </div>

            {{-- On Progress --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">On Progress</p>
                        <p class="mt-2 text-3xl font-bold text-amber-600">{{ $stats['on_progress'] }}</p>
                    </div>
                    <div class="h-12 w-12 bg-amber-50 rounded-xl flex items-center justify-center">
                        <svg class="h-6 w-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-xs">
                    @php $progressPercent = $stats['total'] > 0 ? round(($stats['on_progress'] / $stats['total']) * 100) : 0; @endphp
                    <div class="flex-1 bg-gray-100 rounded-full h-1.5">
                        <div class="bg-amber-500 h-1.5 rounded-full" style="width: {{ $progressPercent }}%"></div>
                    </div>
                    <span class="ml-2 text-amber-600 font-medium">{{ $progressPercent }}%</span>
                </div>
            </div>

            {{-- Terkendala --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Terkendala</p>
                        <p class="mt-2 text-3xl font-bold text-red-600">{{ $stats['terkendala'] }}</p>
                    </div>
                    <div class="h-12 w-12 bg-red-50 rounded-xl flex items-center justify-center">
                        <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-xs">
                    @if($stats['terkendala'] > 0)
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">
                            Perlu perhatian
                        </span>
                    @else
                        <span class="text-gray-400">Tidak ada kendala</span>
                    @endif
                </div>
            </div>

            {{-- Selesai --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Selesai</p>
                        <p class="mt-2 text-3xl font-bold text-emerald-600">{{ $stats['selesai'] }}</p>
                    </div>
                    <div class="h-12 w-12 bg-emerald-50 rounded-xl flex items-center justify-center">
                        <svg class="h-6 w-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-xs">
                    @php $completionRate = $stats['total'] > 0 ? round(($stats['selesai'] / $stats['total']) * 100) : 0; @endphp
                    <span class="text-emerald-600 font-medium">{{ $completionRate }}%</span>
                    <span class="ml-1 text-gray-400">completion rate</span>
                </div>
            </div>
        </div>

        {{-- Aging Level Cards --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-semibold text-gray-900 uppercase tracking-wide">Status Aging Proyek</h2>
                <span class="text-xs text-gray-500">Berdasarkan umur proyek (hari ini - created_on)</span>
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                {{-- On Track --}}
                <div class="relative overflow-hidden rounded-lg bg-gradient-to-br from-emerald-500 to-emerald-600 p-4">
                    <div class="relative z-10">
                        <p class="text-emerald-100 text-xs font-medium">On Track</p>
                        <p class="mt-1 text-2xl font-bold text-white">{{ $stats['on_track'] }}</p>
                        <p class="mt-1 text-xs text-emerald-100">Tepat waktu</p>
                    </div>
                    <div class="absolute right-0 bottom-0 opacity-10">
                        <svg class="h-16 w-16 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    </div>
                </div>

                {{-- Warning --}}
                <div class="relative overflow-hidden rounded-lg bg-gradient-to-br from-amber-400 to-amber-500 p-4">
                    <div class="relative z-10">
                        <p class="text-amber-50 text-xs font-medium">Warning</p>
                        <p class="mt-1 text-2xl font-bold text-white">{{ $stats['warning'] }}</p>
                        <p class="mt-1 text-xs text-amber-50">Mendekati deadline</p>
                    </div>
                    <div class="absolute right-0 bottom-0 opacity-10">
                        <svg class="h-16 w-16 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    </div>
                </div>

                {{-- Critical --}}
                <div class="relative overflow-hidden rounded-lg bg-gradient-to-br from-orange-500 to-orange-600 p-4">
                    <div class="relative z-10">
                        <p class="text-orange-100 text-xs font-medium">Critical</p>
                        <p class="mt-1 text-2xl font-bold text-white">{{ $stats['critical'] }}</p>
                        <p class="mt-1 text-xs text-orange-100">Melebihi target</p>
                    </div>
                    <div class="absolute right-0 bottom-0 opacity-10">
                        <svg class="h-16 w-16 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    </div>
                </div>

                {{-- Overdue --}}
                <div class="relative overflow-hidden rounded-lg bg-gradient-to-br from-red-500 to-red-600 p-4">
                    <div class="relative z-10">
                        <p class="text-red-100 text-xs font-medium">Overdue</p>
                        <p class="mt-1 text-2xl font-bold text-white">{{ $stats['overdue'] }}</p>
                        <p class="mt-1 text-xs text-red-100">Sangat terlambat</p>
                    </div>
                    <div class="absolute right-0 bottom-0 opacity-10">
                        <svg class="h-16 w-16 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- Charts Section Row 1 --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            {{-- Status Chart --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-gray-900">Distribusi Status Proyek</h3>
                    <span class="text-xs text-gray-400">Real-time</span>
                </div>
                <div class="h-56 relative">
                    <canvas id="statusChart"></canvas>
                    <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                        <span class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</span>
                        <span class="text-xs text-gray-500">Total</span>
                    </div>
                </div>
            </div>

            {{-- Aging Chart --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-gray-900">Distribusi Level Aging</h3>
                    <span class="text-xs text-gray-400">Berdasarkan umur proyek</span>
                </div>
                @php
                    $nonSelesai = $stats['total'] - $stats['selesai'];
                    $agingTotal = $stats['on_track'] + $stats['warning'] + $stats['critical'] + $stats['overdue'];
                @endphp
                <div class="h-56 relative">
                    <canvas id="agingChart"></canvas>
                    @if($agingTotal > 0)
                    <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                        <span class="text-2xl font-bold text-gray-900">{{ $agingTotal }}</span>
                        <span class="text-xs text-gray-500">Aktif</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Charts Section Row 2 --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            {{-- PIC Sub Bidang Chart --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-gray-900">Proyek per PIC Sub Bidang</h3>
                </div>
                <div class="h-64">
                    <canvas id="regionChart"></canvas>
                </div>
            </div>

            {{-- Kendala PA Chart --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-gray-900">Distribusi Kendala PA</h3>
                </div>
                <div class="h-48 relative">
                    <canvas id="constraintChart"></canvas>
                    @php $totalConstraints = $paConstraintData->sum(); @endphp
                    @if($totalConstraints > 0)
                    <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                        <span class="text-2xl font-bold text-gray-900">{{ $totalConstraints }}</span>
                        <span class="text-xs text-gray-500">Kendala</span>
                    </div>
                    @endif
                </div>
                @if($paConstraintData->isNotEmpty())
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <table class="w-full text-sm">
                        <tbody class="divide-y divide-gray-50">
                            @foreach($paConstraintData as $constraint => $count)
                            @php
                                $percentage = $totalConstraints > 0 ? round(($count / $totalConstraints) * 100) : 0;
                                $colors = ['bg-red-500', 'bg-orange-500', 'bg-amber-500', 'bg-yellow-500', 'bg-lime-500', 'bg-green-500', 'bg-emerald-500', 'bg-teal-500', 'bg-cyan-500', 'bg-blue-500'];
                                $colorIndex = $loop->index % count($colors);
                                $colorClass = $colors[$colorIndex];
                            @endphp
                            <tr class="flex items-center justify-between py-2">
                                <td class="flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full {{ $colorClass }}"></span>
                                    <span class="text-gray-700 text-xs truncate max-w-[150px]" title="{{ $constraint }}">{{ $constraint }}</span>
                                </td>
                                <td class="flex items-center gap-3">
                                    <span class="font-semibold text-gray-900 text-xs">{{ $count }}</span>
                                    <span class="text-xs text-gray-500 w-10 text-right">{{ $percentage }}%</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="flex items-center justify-between pt-2 mt-2 border-t border-gray-100">
                                <td class="text-xs font-medium text-gray-500">Total Kendala</td>
                                <td class="font-semibold text-gray-900 text-xs">{{ $totalConstraints }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                @endif
            </div>
        </div>

        {{-- Trend Chart --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-gray-900">Tren Penyelesaian Proyek (6 Bulan Terakhir)</h3>
                <div class="flex items-center gap-2">
                    <span class="inline-block w-3 h-3 rounded-full bg-emerald-500"></span>
                    <span class="text-xs text-gray-500">Selesai</span>
                </div>
            </div>
            <div class="h-64">
                <canvas id="trendChart"></canvas>
            </div>
        </div>

        {{-- Proyek Umur Tertinggi Table --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-gray-900">Proyek Umur Tertinggi</h3>
                    <p class="text-xs text-gray-500 mt-0.5">10 proyek tertua di sistem (hari ini - created_on)</p>
                </div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                    {{ $oldestProjects->count() }} Proyek
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No. Proyek</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Pelanggan</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Wilayah</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Umur (Hari)</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Level</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($oldestProjects as $index => $project)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-medium text-gray-900">{{ $project->project_number }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $project->customer_name }}</div>
                                <div class="text-xs text-gray-500">{{ $project->product_name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    {{ $project->region->name ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($project->status === 'On Progress')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5"></span>
                                    On Progress
                                </span>
                                @elseif($project->status === 'Terkendala')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500 mr-1.5"></span>
                                    Terkendala
                                </span>
                                @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                                    Selesai
                                </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <span class="text-sm font-semibold text-gray-900">{{ $project->aging_days }}</span>
                                    <span class="text-xs text-gray-500 ml-1">hari</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($project->aging_level === 'On Track')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-emerald-100 text-emerald-800">On Track</span>
                                @elseif($project->aging_level === 'Warning')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-amber-100 text-amber-800">Warning</span>
                                @elseif($project->aging_level === 'Critical')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-orange-100 text-orange-800">Critical</span>
                                @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">Overdue</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-500">Tidak ada proyek</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Proyek Overdue Table --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-semibold text-gray-900">Proyek Overdue</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Proyek yang melewati target aktivasi (target_activation &lt; hari ini)</p>
                </div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                    {{ $overdueProjects->count() }} Proyek
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No. Proyek</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Pelanggan</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Target Aktivasi</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Overdue</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($overdueProjects as $index => $project)
                        <tr class="hover:bg-gray-50 transition-colors {{ $index < 3 ? 'bg-red-50/30' : '' }}">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    @if($index < 3)
                                    <span class="flex-shrink-0 h-5 w-5 rounded-full bg-red-500 text-white text-xs flex items-center justify-center mr-2 font-bold">{{ $index + 1 }}</span>
                                    @endif
                                    <span class="text-sm font-medium text-gray-900">{{ $project->project_number }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $project->customer_name }}</div>
                                <div class="text-xs text-gray-500">{{ $project->product_name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $project->target_activation?->format('d M Y') ?? '-' }}</div>
                                <div class="text-xs text-gray-500">{{ $project->created_on?->format('d M Y') ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($project->status === 'On Progress')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5"></span>
                                    On Progress
                                </span>
                                @elseif($project->status === 'Terkendala')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500 mr-1.5"></span>
                                    Terkendala
                                </span>
                                @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                                    Selesai
                                </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <span class="text-sm font-semibold text-red-600">{{ $project->overdue_days }}</span>
                                    <span class="text-xs text-gray-500 ml-1">hari</span>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="h-12 w-12 bg-emerald-100 rounded-full flex items-center justify-center mb-3">
                                        <svg class="h-6 w-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <p class="text-sm text-gray-500">Tidak ada proyek overdue</p>
                                    <p class="text-xs text-gray-400 mt-1">Semua proyek tepat waktu</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($overdueProjects->isNotEmpty())
            <div class="px-6 py-3 bg-gray-50 border-t border-gray-100">
                <a href="{{ route('projects.index') }}?filter=overdue" class="text-xs font-medium text-blue-600 hover:text-blue-800 flex items-center justify-center">
                    Lihat semua proyek overdue
                    <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            @endif
        </div>

    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
        Chart.defaults.color = '#6B7280';

        // Status Chart (Doughnut)
        const statusCtx = document.getElementById('statusChart');
        if (statusCtx) {
            new Chart(statusCtx.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['On Progress', 'Terkendala', 'Selesai'],
                    datasets: [{
                        data: [{{ $statusData['On Progress'] ?? 0 }}, {{ $statusData['Terkendala'] ?? 0 }}, {{ $statusData['Selesai'] ?? 0 }}],
                        backgroundColor: ['#F59E0B', '#EF4444', '#10B981'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 15,
                                font: { size: 11 }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const value = context.raw;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                                    return `${context.label}: ${value} (${percentage}%)`;
                                }
                            },
                            backgroundColor: 'rgba(17, 24, 39, 0.9)',
                            padding: 12
                        }
                    }
                }
            });
        }

        // Aging Level Chart (Doughnut with custom center)
        const agingCtx = document.getElementById('agingChart');
        if (agingCtx) {
            new Chart(agingCtx.getContext('2d'), {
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
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 10,
                                font: { size: 10 }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const value = context.raw;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                                    return `${context.label}: ${value} (${percentage}%)`;
                                }
                            },
                            backgroundColor: 'rgba(17, 24, 39, 0.9)',
                            padding: 12
                        }
                    }
                }
            });
        }

        // PIC Sub Bidang Chart (Bar)
        const regionCtx = document.getElementById('regionChart');
        if (regionCtx) {
            new Chart(regionCtx.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: {!! json_encode($picSubBidangData->keys()->toArray()) !!},
                    datasets: [{
                        label: 'Jumlah Proyek',
                        data: {!! json_encode($picSubBidangData->values()->toArray()) !!},
                        backgroundColor: '#3B82F6',
                        borderRadius: 6,
                        barPercentage: 0.6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, font: { size: 10 } },
                            grid: { color: '#F3F4F6' }
                        },
                        x: {
                            ticks: { font: { size: 10 } },
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        // Constraint Chart (Doughnut)
        const constraintCtx = document.getElementById('constraintChart');
        if (constraintCtx) {
            const constraintLabels = {!! json_encode($paConstraintData->keys()->toArray()) !!};
            const constraintValues = {!! json_encode($paConstraintData->values()->toArray()) !!};
            const constraintColors = ['#EF4444', '#F97316', '#F59E0B', '#EAB308', '#84CC16', '#22C55E', '#14B8A6', '#06B6D4', '#0EA5E9', '#6366F1'];

            // Calculate total for percentage
            const total = constraintValues.reduce((a, b) => a + b, 0);

            new Chart(constraintCtx.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: constraintLabels,
                    datasets: [{
                        data: constraintValues,
                        backgroundColor: constraintColors.slice(0, constraintLabels.length),
                        borderWidth: 2,
                        borderColor: '#ffffff',
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '55%',
                    plugins: {
                        legend: {
                            display: false // Hide default legend, using custom HTML legend
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const value = context.raw;
                                    const percentage = total > 0 ? Math.round((value / total) * 100) : 0;
                                    return `${context.label}: ${value} (${percentage}%)`;
                                }
                            },
                            backgroundColor: 'rgba(17, 24, 39, 0.9)',
                            padding: 12,
                            titleFont: { size: 12 },
                            bodyFont: { size: 11 }
                        }
                    }
                }
            });
        }

        // Trend Chart (Line)
        const trendCtx = document.getElementById('trendChart');
        if (trendCtx) {
            new Chart(trendCtx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: {!! json_encode($months) !!},
                    datasets: [{
                        label: 'Proyek Selesai',
                        data: {!! json_encode($completionData) !!},
                        borderColor: '#10B981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        fill: true,
                        tension: 0.4,
                        pointRadius: 4,
                        pointBackgroundColor: '#10B981',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1, font: { size: 10 } },
                            grid: { color: '#F3F4F6' }
                        },
                        x: {
                            ticks: { font: { size: 10 } },
                            grid: { display: false }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
@endsection
