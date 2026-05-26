@extends('layouts.app')

@section('title', 'Edit Proyek')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-6 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-900">Edit Proyek</h1>
            <a href="{{ route('projects.show', $project) }}" class="text-blue-600 hover:text-blue-900">Kembali</a>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <form action="{{ route('projects.update', $project) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-2 gap-4">
                        <div class="mb-4 col-span-2">
                            <label class="block text-sm font-medium text-gray-700">No. Proyek</label>
                            <input type="text" value="{{ $project->project_number }}" disabled class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 shadow-sm">
                        </div>
                        <div class="mb-4 col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Nama Pelanggan</label>
                            <input type="text" name="customer_name" value="{{ $project->customer_name }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Produk</label>
                            <input type="text" name="product_name" value="{{ $project->product_name }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Alamat</label>
                            <input type="text" name="address" value="{{ $project->address }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Jenis Mutasi</label>
                            <input type="text" name="mutation_type" value="{{ $project->mutation_type }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Target Aktivasi</label>
                            <input type="date" name="target_activation" value="{{ $project->target_activation?->format('Y-m-d') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Status PA</label>
                            <input type="text" name="pa_status" value="{{ $project->pa_status }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Nama PTL</label>
                            <input type="text" name="ptl_name" value="{{ $project->ptl_name }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Wilayah (Region)</label>
                            <select name="region_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="">Pilih Wilayah</option>
                                @foreach(\App\Models\Region::orderBy('name')->get() as $region)
                                    <option value="{{ $region->id }}" {{ $project->region_id == $region->id ? 'selected' : '' }}>
                                        {{ $region->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Disposisi PTL</label>
                            <input type="text" name="ptl_disposition" value="{{ $project->ptl_disposition }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Konfirmasi PTL</label>
                            <input type="text" name="ptl_confirmation" value="{{ $project->ptl_confirmation }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div class="mb-4 col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Kendala PA</label>
                            <input type="text" name="pa_constraint" value="{{ $project->pa_constraint }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Target RFS</label>
                            <input type="date" name="target_rfs" value="{{ $project->target_rfs?->format('Y-m-d') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Created Date</label>
                            <input type="date" name="created_date" value="{{ $project->created_date?->format('Y-m-d') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Aging</label>
                            <input type="number" name="aging" value="{{ $project->aging }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Target Penyelesaian</label>
                            <input type="date" name="target_date" value="{{ $project->target_date?->format('Y-m-d') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Status</label>
                            <select name="status" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="On Progress" {{ $project->status == 'On Progress' ? 'selected' : '' }}>On Progress</option>
                                <option value="Terkendala" {{ $project->status == 'Terkendala' ? 'selected' : '' }}>Terkendala</option>
                                <option value="Selesai" {{ $project->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </div>
                        <div class="mb-4 col-span-2">
                            <label class="block text-sm font-medium text-gray-700">Catatan</label>
                            <textarea name="notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ $project->notes }}</textarea>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2">
                        <a href="{{ route('projects.show', $project) }}" class="px-4 py-2 bg-gray-300 rounded-md">Batal</a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
