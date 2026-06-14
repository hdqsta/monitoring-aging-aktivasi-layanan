@extends('layouts.app')

@section('title', 'Import Data Proyek')

@section('content')
<div class="py-12 bg-slate-50 min-h-screen font-inter">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-slate-900">Import Data Proyek</h1>
            <p class="mt-2 text-slate-600">Unggah file Excel untuk memperbarui basis data proyek Anda secara efisien.</p>
        </div>

        <!-- Recent Activity/Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-[16px] border border-slate-100 shadow-sm transition-all hover:shadow-md">
                <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">Total Proyek</p>
                <p class="text-3xl font-bold text-slate-900 mt-2">{{ \App\Models\Project::count() }}</p>
            </div>
            <div class="bg-white p-6 rounded-[16px] border border-slate-100 shadow-sm transition-all hover:shadow-md">
                <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">Selesai</p>
                <p class="text-3xl font-bold text-green-600 mt-2">{{ \App\Models\Project::where('status', 'Selesai')->count() }}</p>
            </div>
            <div class="bg-white p-6 rounded-[16px] border border-slate-100 shadow-sm transition-all hover:shadow-md">
                <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">Terkendala</p>
                <p class="text-3xl font-bold text-yellow-500 mt-2">{{ \App\Models\Project::where('status', 'Terkendala')->count() }}</p>
            </div>
            <div class="bg-white p-6 rounded-[16px] border border-slate-100 shadow-sm transition-all hover:shadow-md">
                <p class="text-sm font-medium text-slate-500 uppercase tracking-wider">Overdue</p>
                <p class="text-3xl font-bold text-red-500 mt-2">
                    @php
                        $overdueDays = \App\Helpers\AgingHelper::getSettings()->overdue_days;
                        $overdueCount = \App\Models\Project::where('status', '!=', 'Selesai')
                            ->where('created_on', '<', now()->subDays($overdueDays)->startOfDay())
                            ->count();
                    @endphp
                    {{ $overdueCount }}
                </p>
            </div>
        </div>

        <!-- Alerts -->
        @if(session('error') || $errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-[12px] mb-8 shadow-sm">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-6 w-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-red-700 font-medium">
                        {{ session('error') ?: 'Ditemukan beberapa kesalahan pada file Anda:' }}
                    </p>
                    @if($errors->any())
                    <ul class="mt-2 text-sm text-red-600 list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    @endif
                </div>
            </div>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Upload Section -->
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white p-8 rounded-[16px] border border-slate-100 shadow-sm">
                    <form action="{{ route('import.preview') }}" method="POST" enctype="multipart/form-data" id="uploadForm" x-data="fileUpload()">
                        @csrf
                        
                        <!-- Drag & Drop Zone -->
                        <div 
                            @click="$refs.fileInput.click()"
                            @dragover.prevent="dragover = true"
                            @dragleave.prevent="dragover = false"
                            @drop.prevent="handleDrop($event)"
                            :class="{'border-blue-500 bg-blue-50': dragover, 'border-slate-200 bg-slate-50': !dragover}"
                            class="relative group border-2 border-dashed rounded-[16px] p-12 text-center transition-all cursor-pointer hover:border-blue-400 hover:bg-slate-50"
                        >
                            <input
                                x-ref="fileInput"
                                type="file"
                                name="file"
                                accept=".xlsx,.xls"
                                class="hidden"
                                @change="handleFileSelect($event)"
                            >

                            <!-- Cloud Icon -->
                            <div class="mb-4 flex justify-center text-slate-400 group-hover:text-blue-500 transition-colors">
                                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                </svg>
                            </div>

                            <div x-show="!file">
                                <p class="text-lg font-semibold text-slate-900">Klik untuk unggah atau seret file ke sini</p>
                                <p class="mt-2 text-sm text-slate-500">Mendukung format .xlsx dan .xls (Maksimal 10MB)</p>
                            </div>

                            <div x-show="file" x-cloak class="flex flex-col items-center">
                                <div class="flex items-center space-x-3 bg-white p-4 rounded-xl shadow-sm border border-slate-100">
                                    <svg class="w-8 h-8 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd" />
                                    </svg>
                                    <div class="text-left">
                                        <p class="text-sm font-bold text-slate-900" x-text="file?.name || ''"></p>
                                        <p class="text-xs text-slate-500" x-text="file ? formatBytes(file.size) : ''"></p>
                                    </div>
                                    <button type="button" @click.stop="removeFile()" class="p-2 text-slate-400 hover:text-red-500 rounded-full hover:bg-red-50">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 flex justify-end">
                            <button 
                                type="submit" 
                                :disabled="!file"
                                :class="{'opacity-50 cursor-not-allowed': !file}"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-blue-200 transition-all flex items-center"
                            >
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                Preview Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Instructional Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-blue-50 p-6 rounded-[16px] border border-blue-100 shadow-sm">
                    <div class="flex items-center mb-4 text-blue-800">
                        <svg class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="font-bold text-lg">Petunjuk Import</h3>
                    </div>
                    <p class="text-sm text-blue-700 leading-relaxed">
                        Pastikan file Excel Anda memiliki <strong>17 kolom</strong> berikut dengan urutan yang tepat untuk memastikan data terproses dengan benar:
                    </p>
                    <div class="mt-4 grid grid-cols-1 gap-2">
                        @foreach(['IDPA', 'namaProduk', 'alamat', 'customerName', 'CREATEDDATE', 'CREATEDON', 'jenisMutasi', 'TargetAktivasi', 'statusPA', 'namaPTL', 'picSubBidang', 'Disposisi PTL', 'Konfirmasi PTL', 'Kendala PA', 'Aging', 'Target RFS', 'NOTE WEEKLY PROGRESS'] as $col)
                        <div class="flex items-center text-xs font-medium text-blue-600 bg-white/50 px-3 py-1.5 rounded-lg border border-blue-100">
                            <span class="w-4 h-4 bg-blue-500 text-white rounded-full flex items-center justify-center text-[10px] mr-2 shrink-0">{{ $loop->iteration }}</span>
                            {{ $col }}
                        </div>
                        @endforeach
                    </div>
                </div>

                @if(Auth::user()->role === 'Admin')
                {{-- Kamus Pemetaan Sidebar Card --}}
                <div class="bg-indigo-50 p-6 rounded-[16px] border border-indigo-100 shadow-sm">
                    <div class="flex items-center mb-4 text-indigo-800">
                        <svg class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                        </svg>
                        <h3 class="font-bold text-lg">Kamus Pemetaan</h3>
                    </div>
                    <p class="text-sm text-indigo-700 leading-relaxed">
                        Menemukan nama wilayah typo/alias (contoh: <code>LAMPiNG</code>) saat import? Anda dapat mengarahkannya ke Wilayah resmi secara instan lewat Kamus Pemetaan.
                    </p>
                    <div class="mt-4">
                        <a href="{{ route('region-mappings.index') }}" class="inline-flex items-center justify-center w-full px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold rounded-xl shadow-sm transition-colors">
                            Buka Kamus Pemetaan
                        </a>
                    </div>
                </div>
                @else
                {{-- Info Box for Officer --}}
                <div class="bg-indigo-50/50 p-6 rounded-[16px] border border-indigo-100/50 shadow-sm">
                    <div class="flex items-center mb-4 text-indigo-800">
                        <svg class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="font-bold text-lg text-indigo-800">Nama Wilayah Typo?</h3>
                    </div>
                    <p class="text-sm text-indigo-700 leading-relaxed">
                        Jika terdapat baris proyek yang dilewati karena kesalahan penulisan wilayah (typo/alias, contoh: <code>LAMPiNG</code>), silakan hubungi <strong>Administrator</strong> untuk mendaftarkan nama alias tersebut di Kamus Pemetaan.
                    </p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function fileUpload() {
    return {
        dragover: false,
        file: null,
        handleFileSelect(event) {
            const files = event.target.files;
            if (files.length > 0) {
                this.file = files[0];
            }
        },
        handleDrop(event) {
            this.dragover = false;
            const files = event.dataTransfer.files;
            if (files.length > 0) {
                this.file = files[0];
                this.$refs.fileInput.files = files;
            }
        },
        removeFile() {
            this.file = null;
            this.$refs.fileInput.value = '';
        },
        formatBytes(bytes, decimals = 2) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const dm = decimals < 0 ? 0 : decimals;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
        }
    }
}
</script>

<style>
    [x-cloak] { display: none !important; }
</style>
@endsection
