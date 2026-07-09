@extends('layouts.app')

@section('title', 'Log Aktivitas (Audit Trail)')

@section('content')
<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header Section -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-slate-900">Log Aktivitas (Audit Trail)</h1>
                <p class="mt-1 text-slate-500">Tinjau seluruh riwayat audit dan perubahan data dalam sistem secara real-time.</p>
            </div>
        </div>

        <!-- Filter & Search Section -->
        <div class="mb-6 bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <form action="{{ route('activity-logs.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
                <div class="flex-1 w-full">
                    <label for="search" class="block text-xs font-bold uppercase text-slate-500 tracking-wider mb-2">Cari Aktivitas</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                        <input type="text" name="search" id="search" value="{{ request('search') }}"
                               class="pl-10 w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all text-sm text-slate-700"
                               placeholder="Cari berdasarkan deskripsi log...">
                    </div>
                </div>

                <div class="w-full md:w-64">
                    <label for="category" class="block text-xs font-bold uppercase text-slate-500 tracking-wider mb-2">Kategori Log</label>
                    <select name="category" id="category"
                            class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all text-sm text-slate-700 cursor-pointer">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>
                                {{ ucfirst($cat) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2 w-full md:w-auto">
                    <button type="submit" class="w-full md:w-auto px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl shadow-sm text-sm transition-colors duration-200">
                        Filter
                    </button>
                    @if(request('search') || request('category'))
                        <a href="{{ route('activity-logs.index') }}" class="w-full md:w-auto px-6 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold rounded-xl text-sm transition-colors duration-200 text-center">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden mb-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/75 border-b border-slate-100">
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Waktu</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Pengguna (Aktor)</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Kategori</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Deskripsi Aktivitas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($logs as $log)
                        <tr class="hover:bg-slate-50/30 transition-colors duration-150">
                            <!-- Waktu -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                {{ $log->created_at->timezone('Asia/Jakarta')->translatedFormat('d M Y H:i:s') }}
                            </td>

                            <!-- Pengguna -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($log->causer)
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-semibold text-slate-850">{{ $log->causer->name }}</span>
                                        @php
                                            $badgeClasses = [
                                                'Admin' => 'bg-purple-50 text-purple-700 border border-purple-100',
                                                'Officer' => 'bg-blue-50 text-blue-700 border border-blue-100',
                                                'PTL' => 'bg-emerald-50 text-emerald-700 border border-emerald-100',
                                                'Manager' => 'bg-amber-50 text-amber-700 border border-amber-100',
                                            ][$log->causer->role] ?? 'bg-slate-50 text-slate-600 border border-slate-100';
                                        @endphp
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold {{ $badgeClasses }}">
                                            {{ $log->causer->role }}
                                        </span>
                                    </div>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200 uppercase tracking-wider">
                                        Sistem / Auto
                                    </span>
                                @endif
                            </td>

                            <!-- Kategori -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span class="px-2 py-1 rounded bg-slate-100 text-slate-600 text-xs font-semibold uppercase tracking-wider">
                                    {{ $log->log_name ?: 'default' }}
                                </span>
                            </td>

                            <!-- Deskripsi -->
                            <td class="px-6 py-4 text-sm text-slate-700 leading-relaxed max-w-lg">
                                <div class="font-medium text-slate-800">{{ $log->description }}</div>
                                @if($log->properties && is_array($log->properties) && count($log->properties) > 0)
                                    <div class="mt-2 text-[11px] font-mono bg-slate-50 p-2.5 rounded-lg border border-slate-100 text-slate-600 overflow-x-auto">
                                        @foreach($log->properties as $key => $val)
                                            <div class="flex gap-2">
                                                <span class="font-bold text-slate-500">{{ $key }}:</span>
                                                <span>{{ is_array($val) ? json_encode($val) : $val }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-slate-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <p class="text-slate-500 font-medium">Belum ada log aktivitas yang tercatat.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $logs->links() }}
        </div>

    </div>
</div>
@endsection
