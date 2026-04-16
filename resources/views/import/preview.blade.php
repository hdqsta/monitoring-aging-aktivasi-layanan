@extends('layouts.app')

@section('title', 'Preview Import Data')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-6 flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Preview Data Import</h1>
                <p class="mt-2 text-gray-600">Periksa data sebelum melakukan import</p>
            </div>
            <a href="{{ route('import.index') }}" class="text-gray-600 hover:text-gray-900">
                &larr; Kembali
            </a>
        </div>

        <!-- Duplicate Warning -->
        @if($existingCount > 0)
        <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-yellow-700">
                        Ditemukan <strong>{{ $existingCount }}</strong> proyek dengan nomor yang sudah ada di database.
                        Pilih aksi di bawah untuk menangani duplikasi.
                    </p>
                </div>
            </div>
        </div>
        @endif

        <!-- Import Action - Top -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Konfirmasi Import</h2>

                @if($existingCount > 0)
                <form action="{{ route('import.process') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <input type="hidden" name="filePath" value="{{ $filePath }}">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Aksi untuk data duplikat:
                        </label>
                        <div class="space-y-2">
                            <label class="inline-flex items-center">
                                <input type="radio" name="action" value="update" class="form-radio text-blue-600" checked>
                                <span class="ml-2">Update data yang sudah ada</span>
                            </label>
                            <br>
                            <label class="inline-flex items-center">
                                <input type="radio" name="action" value="skip" class="form-radio text-blue-600">
                                <span class="ml-2">Lewati data yang sudah ada</span>
                            </label>
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-md">
                            Import Data
                        </button>
                        <a href="{{ route('import.index') }}" class="ml-4 text-gray-600 hover:text-gray-900">
                            Batal
                        </a>
                    </div>
                </form>
                @else
                <form action="{{ route('import.process') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="filePath" value="{{ $filePath }}">
                    <input type="hidden" name="action" value="update">
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-md">
                        Import Data
                    </button>
                    <a href="{{ route('import.index') }}" class="ml-4 text-gray-600 hover:text-gray-900">
                        Batal
                    </a>
                </form>
                @endif
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6 overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            @foreach($displayHeaders as $key => $label)
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ $label }}
                            </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($previewRows as $row)
                        <tr>
                            @foreach($displayHeaders as $key => $label)
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $row[$key] ?? '-' }}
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
@endsection
