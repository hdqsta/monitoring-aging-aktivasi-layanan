@extends('layouts.app')

@section('title', 'Kamus Pemetaan Wilayah')

@section('content')
<div class="py-12 bg-slate-50 min-h-screen font-inter">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center space-x-4">
                <a href="{{ route('project-cleanup.index') }}" class="p-3 bg-white text-slate-400 hover:text-slate-600 rounded-2xl shadow-sm border border-slate-200 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div class="p-3 bg-blue-600 rounded-2xl shadow-lg shadow-blue-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Kamus Pemetaan Wilayah</h1>
                    <p class="text-slate-500 mt-1 font-medium">Kelola alias nama wilayah (typo Excel) dan arahkan ke data Master resmi.</p>
                </div>
            </div>
        </div>

        @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 rounded-r-xl flex items-center">
            <svg class="h-5 w-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <span class="text-green-800 font-medium">{{ session('success') }}</span>
        </div>
        @endif
        @if($errors->any())
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl flex items-start">
            <svg class="h-5 w-5 text-red-500 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <ul class="list-disc list-inside text-red-800 font-medium">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="space-y-8">
            <!-- Bagian 1: Log Penolakan Impor -->
            <div class="bg-white rounded-[24px] shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-8 py-5 border-b border-slate-100 bg-red-50/30 flex justify-between items-center">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Log Penolakan Impor (Belum Terpetakan)</h2>
                        <p class="text-sm text-slate-500 mt-1">Data Excel dengan teks wilayah ini ditolak otomatis oleh sistem. Petakan agar bisa diimpor ulang.</p>
                    </div>
                    <span class="px-3 py-1 bg-red-100 text-red-700 font-bold rounded-full text-xs">{{ $unmappedLogs->count() }} Anomali</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50/50">
                            <tr>
                                <th class="px-8 py-4 text-left text-xs font-bold text-slate-500 uppercase">String Asli (Typo)</th>
                                <th class="px-8 py-4 text-left text-xs font-bold text-slate-500 uppercase">Percobaan Impor</th>
                                <th class="px-8 py-4 text-left text-xs font-bold text-slate-500 uppercase">Terakhir Terdeteksi</th>
                                <th class="px-8 py-4 text-right text-xs font-bold text-slate-500 uppercase">Aksi (Resolve)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($unmappedLogs as $log)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-8 py-4 whitespace-nowrap text-sm font-bold text-red-600">{{ $log->raw_string }}</td>
                                <td class="px-8 py-4 whitespace-nowrap text-sm text-slate-600">{{ $log->attempt_count }} kali ditolak</td>
                                <td class="px-8 py-4 whitespace-nowrap text-sm text-slate-500">{{ $log->last_seen_at->diffForHumans() }}</td>
                                <td class="px-8 py-4 whitespace-nowrap text-right">
                                    <form action="{{ route('region-mappings.store') }}" method="POST" class="inline-flex items-center gap-2" onsubmit="return confirm('Apakah Anda yakin ingin memetakan alias \'{{ $log->raw_string }}\' ke wilayah resmi ini? Tindakan ini akan meloloskan data proyek dengan nama ini pada import berikutnya.')">
                                        @csrf
                                        <input type="hidden" name="raw_string" value="{{ $log->raw_string }}">
                                        <select name="region_id" class="text-sm border-slate-200 rounded-xl py-2 pl-3 pr-8 focus:ring-blue-500 focus:border-blue-500" required>
                                            <option value="">-- Pilih Wilayah Resmi --</option>
                                            @foreach($regions as $region)
                                                <option value="{{ $region->id }}">{{ $region->name }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm font-bold rounded-xl hover:bg-blue-700 transition-colors shadow-sm">
                                            Petakan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-8 py-12 text-center text-slate-500">
                                    <div class="flex flex-col items-center">
                                        <svg class="h-10 w-10 text-slate-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <h3 class="text-sm font-bold text-slate-900">Tidak ada log penolakan</h3>
                                        <p class="text-sm">Semua data Excel yang diimpor memiliki wilayah yang valid.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Bagian 2: Kamus Pemetaan Aktif -->
            <div class="bg-white rounded-[24px] shadow-sm border border-slate-100 overflow-hidden">
                <div class="px-8 py-5 border-b border-slate-100 flex justify-between items-center">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Pemetaan Aktif (Kamus)</h2>
                        <p class="text-sm text-slate-500 mt-1">Daftar alias yang mengarahkan teks Excel ke Wilayah resmi. Pembaruan di sini akan mentransfer proyek lama ke wilayah baru secara massal.</p>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">
                        <thead class="bg-slate-50/50">
                            <tr>
                                <th class="px-8 py-4 text-left text-xs font-bold text-slate-500 uppercase">String Excel (Alias)</th>
                                <th class="px-8 py-4 text-left text-xs font-bold text-slate-500 uppercase">Dipetakan ke Wilayah</th>
                                <th class="px-8 py-4 text-right text-xs font-bold text-slate-500 uppercase">Aksi (Redirect)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($mappings as $mapping)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-8 py-4 whitespace-nowrap text-sm font-bold text-slate-900">{{ $mapping->pic_sub_bidang_value }}</td>
                                <td class="px-8 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-700/10">
                                        {{ $mapping->region->name ?? 'Wilayah Dihapus' }}
                                    </span>
                                </td>
                                <td class="px-8 py-4 whitespace-nowrap text-right">
                                    <form action="{{ route('region-mappings.update', $mapping->id) }}" method="POST" class="inline-flex items-center gap-2" onsubmit="return confirm('Peringatan: Pembaruan ini akan secara otomatis memindahkan SELURUH PROYEK lama yang sebelumnya diimpor menggunakan teks ini ke wilayah yang baru. Apakah Anda yakin?')">
                                        @csrf
                                        @method('PUT')
                                        <select name="region_id" class="text-sm border-slate-200 rounded-xl py-2 pl-3 pr-8 focus:ring-amber-500 focus:border-amber-500">
                                            @foreach($regions as $region)
                                                <option value="{{ $region->id }}" {{ $mapping->region_id == $region->id ? 'selected' : '' }}>{{ $region->name }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="px-4 py-2 bg-amber-500 text-white text-sm font-bold rounded-xl hover:bg-amber-600 transition-colors shadow-sm">
                                            Alihkan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
