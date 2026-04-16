@extends('layouts.app')

@section('title', 'Import Data Proyek')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Import Data Proyek dari Excel</h1>
            <p class="mt-2 text-gray-600">Upload file Excel untuk mengimpor data proyek</p>
        </div>

        {{-- Error Messages --}}
        @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-red-700">{{ session('error') }}</p>
                </div>
            </div>
        </div>
        @endif

        @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-green-700">{{ session('success') }}</p>
                </div>
            </div>
        </div>
        @endif

        @if($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <ul class="text-sm text-red-700 list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endif

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <form action="{{ route('import.preview') }}" method="POST" enctype="multipart/form-data" id="uploadForm" class="space-y-6">
                    @csrf

                    <!-- Drag & Drop Zone -->
                    <div class="relative">
                        <div
                            id="dropZone"
                            class="border-2 border-dashed border-gray-300 bg-gray-50 rounded-lg p-8 text-center transition-colors cursor-pointer hover:border-gray-400"
                        >
                            <input
                                id="fileInput"
                                type="file"
                                name="file"
                                accept=".xlsx,.xls"
                                class="hidden"
                            >

                            <div id="uploadPrompt">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <p class="mt-2 text-sm text-gray-600">
                                    <span class="font-medium text-blue-600">Klik untuk upload</span> atau drag & drop file Excel
                                </p>
                                <p class="mt-1 text-xs text-gray-500">
                                    Format: .xlsx atau .xls (max 10MB)
                                </p>
                            </div>

                            <div id="fileSelected" class="hidden flex items-center justify-center space-x-3">
                                <svg class="h-10 w-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <div class="text-left">
                                    <p class="text-sm font-medium text-gray-900" id="fileName"></p>
                                    <p class="text-xs text-gray-500" id="fileSize"></p>
                                </div>
                                <button type="button" id="removeFile" class="text-red-500 hover:text-red-700">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <script>
                    (function() {
                        const dropZone = document.getElementById('dropZone');
                        const fileInput = document.getElementById('fileInput');
                        const uploadPrompt = document.getElementById('uploadPrompt');
                        const fileSelected = document.getElementById('fileSelected');
                        const fileName = document.getElementById('fileName');
                        const fileSize = document.getElementById('fileSize');
                        const removeFile = document.getElementById('removeFile');

                        dropZone.addEventListener('click', function(e) {
                            if (e.target.id !== 'removeFile' && !e.target.closest('#removeFile')) {
                                fileInput.click();
                            }
                        });

                        fileInput.addEventListener('change', function() {
                            if (this.files && this.files[0]) {
                                showFile(this.files[0]);
                            }
                        });

                        dropZone.addEventListener('dragover', function(e) {
                            e.preventDefault();
                            this.classList.add('border-blue-500', 'bg-blue-50');
                        });

                        dropZone.addEventListener('dragleave', function(e) {
                            e.preventDefault();
                            this.classList.remove('border-blue-500', 'bg-blue-50');
                        });

                        dropZone.addEventListener('drop', function(e) {
                            e.preventDefault();
                            this.classList.remove('border-blue-500', 'bg-blue-50');
                            if (e.dataTransfer.files && e.dataTransfer.files[0]) {
                                fileInput.files = e.dataTransfer.files;
                                showFile(e.dataTransfer.files[0]);
                            }
                        });

                        removeFile.addEventListener('click', function(e) {
                            e.stopPropagation();
                            fileInput.value = '';
                            uploadPrompt.classList.remove('hidden');
                            fileSelected.classList.add('hidden');
                        });

                        function showFile(file) {
                            fileName.textContent = file.name;
                            fileSize.textContent = (file.size / 1024).toFixed(2) + ' KB';
                            uploadPrompt.classList.add('hidden');
                            fileSelected.classList.remove('hidden');
                        }
                    })();
                    </script>

                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-blue-700">
                                    <strong>Format Kolom Excel (17 kolom strict):</strong><br>
                                    IDPA, namaProduk, alamat, customerName, CREATEDDATE, CREATEDON, jenisMutasi, TargetAktivasi, statusPA, namaPTL, picSubBidang, Disposisi PTL, Konfirmasi PTL, Kendala PA, Aging, Target RFS, NOTE WEEKLY PROGRESS.</p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-md">
                            Preview Data
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Recent Imports -->
        <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Statistik Data</h2>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-500">Total Proyek (IDPA)</p>
                        <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Project::count() }}</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-500">PA Selesai</p>
                        <p class="text-2xl font-bold text-green-600">{{ \App\Models\Project::where('status', 'Selesai')->count() }}</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-500">PA Terkendala</p>
                        <p class="text-2xl font-bold text-yellow-600">{{ \App\Models\Project::where('status', 'Terkendala')->count() }}</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p class="text-sm text-gray-500">PA Overdue</p>
                        <p class="text-2xl font-bold text-red-600">{{ \App\Models\Project::where('aging_level', 'Overdue')->count() }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
