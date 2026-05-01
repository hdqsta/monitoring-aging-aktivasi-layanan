@extends('layouts.app')

@section('title', 'Detail Proyek')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-6 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-900">Detail Proyek</h1>
            <a href="{{ route('projects.index') }}" class="text-blue-600 hover:text-blue-900">Kembali</a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Project Info -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Informasi Proyek</h3>
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-4">
                        <div class="grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">No. Proyek</dt>
                            <dd class="text-sm text-gray-900 col-span-2">{{ $project->project_number }}</dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Pelanggan</dt>
                            <dd class="text-sm text-gray-900 col-span-2">{{ $project->customer_name }}</dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Produk</dt>
                            <dd class="text-sm text-gray-900 col-span-2">{{ $project->product_name ?? '-' }}</dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Alamat</dt>
                            <dd class="text-sm text-gray-900 col-span-2">{{ $project->address ?? '-' }}</dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Jenis Mutasi</dt>
                            <dd class="text-sm text-gray-900 col-span-2">{{ $project->mutation_type ?? '-' }}</dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Target Aktivasi</dt>
                            <dd class="text-sm text-gray-900 col-span-2">{{ $project->target_activation?->format('d/m/Y') ?? '-' }}</dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Status PA</dt>
                            <dd class="text-sm text-gray-900 col-span-2">{{ $project->pa_status ?? '-' }}</dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Nama PTL</dt>
                            <dd class="text-sm text-gray-900 col-span-2">{{ $project->ptl_name ?? '-' }}</dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">PIC Sub Bidang</dt>
                            <dd class="text-sm text-gray-900 col-span-2">{{ $project->pic_sub_bidang ?? '-' }}</dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Disposisi PTL</dt>
                            <dd class="text-sm text-gray-900 col-span-2">{{ $project->ptl_disposition ?? '-' }}</dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Konfirmasi PTL</dt>
                            <dd class="text-sm text-gray-900 col-span-2">{{ $project->ptl_confirmation ?? '-' }}</dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Kendala PA</dt>
                            <dd class="text-sm text-gray-900 col-span-2">{{ $project->pa_constraint ?? '-' }}</dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Target RFS</dt>
                            <dd class="text-sm text-gray-900 col-span-2">{{ $project->target_rfs?->format('d/m/Y') ?? '-' }}</dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Target Penyelesaian</dt>
                            <dd class="text-sm text-gray-900 col-span-2">{{ $project->target_date?->format('d/m/Y') ?? '-' }}</dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Status</dt>
                            <dd class="col-span-2">
                                @if($project->status === 'On Progress')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">On Progress</span>
                                @elseif($project->status === 'Terkendala')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Terkendala</span>
                                @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Selesai</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Aging Info -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Status Aging</h3>
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-4">
                        <div class="grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Aging Days</dt>
                            <dd class="text-sm text-gray-900 col-span-2">{{ $project->aging_days }} hari</dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Level</dt>
                            <dd class="col-span-2">
                                @if($project->aging_level === 'On Track')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">On Track</span>
                                @elseif($project->aging_level === 'Warning')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Warning</span>
                                @elseif($project->aging_level === 'Critical')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800">Critical</span>
                                @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Overdue</span>
                                @endif
                            </dd>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <dt class="text-sm font-medium text-gray-500">Catatan</dt>
                            <dd class="text-sm text-gray-900 col-span-2">{{ $project->notes ?? '-' }}</dd>
                        </div>
                    </dl>

                    <div class="mt-6 flex gap-3">
                        @if(Auth::user()->isAdmin())
                        <a href="{{ route('projects.edit', $project) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">Edit Proyek</a>
                        @endif

                        @if(Auth::user()->isPTL())
                        <a href="{{ route('projects.progress.form', $project) }}"
                           class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-md">Update Progress</a>
                        @endif
                    </div>

                    @if($project->updated_by)
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <p class="text-xs text-gray-400">
                            Terakhir diubah oleh: <span class="font-semibold text-gray-600">{{ $project->updater->name ?? 'Unknown' }}</span>
                            (ID: {{ $project->updated_by }}) — {{ $project->updated_at?->format('d M Y H:i') }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Note Weekly History --}}
        <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h3 class="text-lg font-semibold mb-4">Riwayat Note Weekly</h3>
                <div x-data="{ notes: [], loading: true }" x-init="
                    fetch('{{ route('projects.notes.index', $project) }}', {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    }).then(r => r.json()).then(d => { notes = d.notes; loading = false; }).catch(() => { loading = false; })
                ">
                    <template x-if="loading">
                        <p class="text-sm text-slate-400 text-center py-4">Memuat...</p>
                    </template>
                    <template x-if="!loading && notes.length === 0">
                        <p class="text-sm text-slate-400 italic text-center py-4">Belum ada catatan mingguan.</p>
                    </template>
                    <div class="space-y-3">
                        <template x-for="note in notes" :key="note.id">
                            <div class="border border-slate-100 rounded-xl p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-xs font-bold text-slate-900" x-text="note.user_name"></span>
                                    <span class="text-xs text-slate-400" x-text="note.created_at"></span>
                                </div>
                                <template x-if="note.kendala">
                                    <div class="mb-2">
                                        <p class="text-[10px] font-bold text-red-500 uppercase mb-1">Kendala</p>
                                        <p class="text-sm text-slate-700" x-text="note.kendala"></p>
                                    </div>
                                </template>
                                <template x-if="note.progress">
                                    <div>
                                        <p class="text-[10px] font-bold text-emerald-500 uppercase mb-1">Progress</p>
                                        <p class="text-sm text-slate-700" x-text="note.progress"></p>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
