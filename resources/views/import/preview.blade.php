@extends('layouts.app')

@section('title', 'Preview Data Import')

@section('content')
<div class="py-12 bg-slate-50 min-h-screen font-inter" 
     x-data="{ 
         action: 'update', 
         filterTab: 'all', 
         individualDecisions: {{ json_encode(array_fill_keys(array_filter(array_column(array_filter($previewRows, fn($r) => (bool)($r['is_duplicate'] ?? false)), 'idpa')), 'update')) }} 
     }"
     x-init="$watch('action', val => { Object.keys(individualDecisions).forEach(k => individualDecisions[k] = val) })">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
            <div>
                <h1 class="text-3xl font-bold text-slate-900">Preview Data Import</h1>
                <p class="mt-2 text-slate-600">Tinjau data Anda sebelum diimpor ke dalam sistem.</p>
            </div>
            <a href="{{ route('import.index') }}" class="inline-flex items-center text-sm font-semibold text-slate-600 hover:text-blue-600 transition-colors">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Upload
            </a>
        </div>

        <!-- Duplicate Warning Alert -->
        @if($existingCount > 0)
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-6 rounded-r-[16px] mb-8 shadow-sm">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-bold text-yellow-800">Perbedaan Data Duplikat Terdeteksi</h3>
                    <p class="mt-1 text-sm text-yellow-700 leading-relaxed">
                        Kami menemukan <strong>{{ $existingCount }} proyek</strong> yang memiliki perbedaan data dengan database. Silakan pilih bagaimana sistem harus menangani data yang tumpang tindih ini pada konfigurasi di bawah.
                    </p>
                </div>
            </div>
        </div>
        @endif

        <!-- Configuration & Action Card -->
        <div class="bg-white rounded-[16px] border border-slate-100 shadow-sm overflow-hidden mb-8">
            <div class="p-8">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-8">
                    <div class="flex-1">
                        <h2 class="text-xl font-bold text-slate-900 mb-4">Konfigurasi Import</h2>
                        
                        <form action="{{ route('import.process') }}" method="POST" id="importForm" class="space-y-6">
                            @csrf
                            <input type="hidden" name="filePath" value="{{ $filePath }}">

                            @if($existingCount > 0)
                            <div class="bg-slate-50 p-6 rounded-xl border border-slate-100">
                                <label class="block text-sm font-bold text-slate-700 mb-4 uppercase tracking-wider">Aksi untuk Data Duplikat</label>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <label class="relative flex items-center p-4 bg-white border border-slate-200 rounded-lg cursor-pointer hover:border-blue-300 transition-all">
                                        <input type="radio" name="action" value="update" x-model="action" class="w-4 h-4 text-blue-600 border-slate-300 focus:ring-blue-500">
                                        <div class="ml-3">
                                            <span class="block text-sm font-bold text-slate-900">Update Data</span>
                                            <span class="block text-xs text-slate-500">Perbarui informasi pada data yang sudah ada.</span>
                                        </div>
                                    </label>
                                    <label class="relative flex items-center p-4 bg-white border border-slate-200 rounded-lg cursor-pointer hover:border-blue-300 transition-all">
                                        <input type="radio" name="action" value="skip" x-model="action" class="w-4 h-4 text-blue-600 border-slate-300 focus:ring-blue-500">
                                        <div class="ml-3">
                                            <span class="block text-sm font-bold text-slate-900">Lewati (Skip)</span>
                                            <span class="block text-xs text-slate-500">Hanya impor data baru yang belum ada.</span>
                                        </div>
                                    </label>
                                </div>
                            </div>
                            @else
                                <input type="hidden" name="action" value="update">
                                <div class="bg-green-50 p-4 rounded-xl border border-green-100 flex items-center text-green-700">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-sm font-medium">Semua data valid dan siap untuk diimpor.</span>
                                </div>
                            @endif

                            <div class="flex items-center space-x-4 pt-4 border-t border-slate-100">
                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-green-200 transition-all flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                    </svg>
                                    Proses Import Data
                                </button>
                                <a href="{{ route('import.index') }}" class="text-slate-500 hover:text-red-600 font-semibold transition-colors">
                                    Batalkan
                                </a>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Stats Card -->
                    <div class="md:w-64 bg-blue-600 p-6 rounded-2xl text-white shadow-xl shadow-blue-200">
                        <p class="text-blue-100 text-xs font-bold uppercase tracking-widest mb-2">Ringkasan Data</p>
                        <div class="space-y-4">
                            <div>
                                <p class="text-3xl font-bold">{{ count($previewRows) }}</p>
                                <p class="text-blue-100 text-xs mt-1">Total Baris Terpengaruh</p>
                            </div>
                            <div class="pt-4 border-t border-blue-500">
                                <p class="text-xl font-bold">{{ $existingCount }}</p>
                                <p class="text-blue-100 text-xs mt-1">Duplikat dengan Perubahan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Table Container -->
        <div class="bg-white rounded-[16px] border border-slate-100 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 bg-slate-50/50">
                <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                    <div>
                        <h3 class="font-bold text-slate-900">Tinjauan Baris Data</h3>
                        <p class="text-xs text-slate-500 mt-1 font-medium text-slate-500">Menampilkan baris data baru dan data yang mengalami perubahan saja.</p>
                    </div>
                    <!-- Form Limit Opsi -->
                    <form action="{{ route('import.preview') }}" method="POST" class="flex items-center gap-2">
                        @csrf
                        <input type="hidden" name="filePath" value="{{ $filePath }}">
                        <label for="limit" class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Limit Tampilan:</label>
                        <select name="limit" id="limit" onchange="this.form.submit()" class="text-xs font-bold text-slate-700 bg-white border border-slate-200 rounded-lg px-2 py-1 focus:ring-blue-500 focus:border-blue-500 cursor-pointer">
                            <option value="10" {{ $limit == 10 ? 'selected' : '' }}>10 Baris</option>
                            <option value="50" {{ $limit == 50 ? 'selected' : '' }}>50 Baris</option>
                            <option value="100" {{ $limit == 100 ? 'selected' : '' }}>100 Baris</option>
                            <option value="250" {{ $limit == 250 ? 'selected' : '' }}>250 Baris</option>
                            <option value="10000" {{ $limit >= 10000 ? 'selected' : '' }}>Semua Baris</option>
                        </select>
                    </form>
                </div>
                
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" @click="filterTab = 'all'" :class="filterTab === 'all' ? 'bg-blue-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'" class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition-all">
                        Semua
                    </button>
                    <button type="button" @click="filterTab = 'duplicate'" :class="filterTab === 'duplicate' ? 'bg-amber-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'" class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition-all">
                        Duplikat
                    </button>
                    <button type="button" @click="filterTab = 'new'" :class="filterTab === 'new' ? 'bg-green-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'" class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition-all">
                        Data Baru
                    </button>
                </div>
            </div>
            
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-white sticky top-0 z-10">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider border-b border-slate-100 whitespace-nowrap bg-white">
                                Status Data
                            </th>
                            @foreach($displayHeaders as $key => $label)
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider border-b border-slate-100 whitespace-nowrap bg-white">
                                {{ $label }}
                            </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($previewRows as $row)
                        <tr class="hover:bg-blue-50/30 transition-colors group"
                            x-show="filterTab === 'all' || (filterTab === 'duplicate' && {{ $row['is_duplicate'] ? 'true' : 'false' }}) || (filterTab === 'new' && {{ !$row['is_duplicate'] ? 'true' : 'false' }})">
                            <td class="px-6 py-4 text-sm whitespace-nowrap font-medium">
                                @if($row['is_duplicate'])
                                    <div class="flex flex-col gap-2 max-w-[150px]">
                                        <div class="flex items-center gap-1.5">
                                            <span x-show="individualDecisions['{{ $row['idpa'] }}'] === 'update'" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                                <span class="w-1.5 h-1.5 mr-1.5 rounded-full bg-amber-500"></span>
                                                Update Data
                                            </span>
                                            <span x-show="individualDecisions['{{ $row['idpa'] }}'] === 'skip'" class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                                <span class="w-1.5 h-1.5 mr-1.5 rounded-full bg-slate-400"></span>
                                                Dilewati (Skip)
                                            </span>
                                        </div>
                                        <select name="decisions[{{ $row['idpa'] }}]" 
                                                x-model="individualDecisions['{{ $row['idpa'] }}']" 
                                                class="text-xs font-bold text-slate-700 bg-white border border-slate-200 rounded-lg px-2 py-1 focus:ring-blue-500 focus:border-blue-500 cursor-pointer">
                                            <option value="update">Update</option>
                                            <option value="skip">Skip</option>
                                        </select>
                                    </div>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-green-50 text-green-700 border border-green-200">
                                        <span class="w-1.5 h-1.5 mr-1.5 rounded-full bg-green-500"></span>
                                        Data Baru
                                    </span>
                                @endif
                            </td>
                            @foreach($displayHeaders as $key => $label)
                            <td class="px-6 py-4 text-sm text-slate-600 group-hover:text-slate-900 transition-colors whitespace-nowrap">
                                @if(isset($row['changed_fields'][$key]))
                                    <div class="flex flex-col">
                                        <span class="inline-block bg-amber-50 text-amber-800 border border-amber-200 rounded px-2 py-1 text-xs font-bold w-max" title="Data baru dari Excel berbeda dengan Database">
                                            {{ empty($row[$key]) ? '-' : $row[$key] }}
                                        </span>
                                        <span class="text-[10px] text-slate-400 mt-1 italic font-medium">DB: {{ empty($row['changed_fields'][$key]) ? '-' : $row['changed_fields'][$key] }}</span>
                                    </div>
                                @else
                                    @if(empty($row[$key]))
                                        <span class="text-slate-300 italic">-</span>
                                    @else
                                        {{ $row[$key] }}
                                    @endif
                                @endif
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar {
        height: 8px;
        width: 8px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f5f9;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
</style>
@endsection
