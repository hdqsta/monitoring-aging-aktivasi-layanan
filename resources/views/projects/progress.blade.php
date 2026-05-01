@extends('layouts.app')

@section('title', 'Update Progress - ' . $project->project_number)

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-6 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-900">Update Progress Proyek</h1>
            <a href="{{ route('projects.show', $project) }}" class="text-blue-600 hover:text-blue-900">Kembali</a>
        </div>

        {{-- Project Summary --}}
        <div class="bg-white shadow-sm sm:rounded-lg p-6 mb-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase">IDPA</p>
                    <p class="font-bold text-slate-900">{{ $project->project_number }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase">Customer</p>
                    <p class="font-bold text-slate-700">{{ $project->customer_name }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase">Wilayah</p>
                    <p class="font-bold text-slate-700">{{ $project->pic_sub_bidang ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase">Aging</p>
                    <p class="font-bold text-slate-900">{{ $project->aging_days }} hari
                        <span class="text-xs px-2 py-0.5 rounded-full
                            @if($project->aging_level === 'On Track') bg-green-100 text-green-700
                            @elseif($project->aging_level === 'Warning') bg-yellow-100 text-yellow-700
                            @elseif($project->aging_level === 'Critical') bg-orange-100 text-orange-700
                            @else bg-red-100 text-red-700 @endif">{{ $project->aging_level }}</span>
                    </p>
                </div>
            </div>
        </div>

        {{-- Progress Update Form --}}
        <div class="bg-white shadow-sm sm:rounded-lg p-6 mb-6">
            <h3 class="text-lg font-semibold mb-4">Data Progress</h3>

            @if ($errors->any())
            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                <ul class="text-sm text-red-700 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('projects.progress.update', $project) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Kendala PA — WAJIB (Workflow Lock anchor) --}}
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700">
                            Kendala PA <span class="text-red-500">*</span>
                        </label>
                        <select name="pa_constraint" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                id="pa-constraint-select">
                            <option value="">-- Pilih Kendala PA --</option>
                            <option value="Tidak Ada Kendala" {{ $project->pa_constraint === 'Tidak Ada Kendala' ? 'selected' : '' }}>Tidak Ada Kendala</option>
                            <option value="Sesuai SLA" {{ $project->pa_constraint === 'Sesuai SLA' ? 'selected' : '' }}>Sesuai SLA</option>
                            <option value="Menunggu Investigasi Lapangan" {{ $project->pa_constraint === 'Menunggu Investigasi Lapangan' ? 'selected' : '' }}>Menunggu Investigasi Lapangan</option>
                            <option value="__custom__" {{ $project->pa_constraint && !in_array($project->pa_constraint, ['Tidak Ada Kendala', 'Sesuai SLA', 'Menunggu Investigasi Lapangan', '00 Tidak Ada Kendala']) ? 'selected' : '' }}>Lainnya (tulis manual)</option>
                        </select>
                        <input type="text" name="pa_constraint_custom" id="pa-constraint-custom"
                               value="{{ $project->pa_constraint && !in_array($project->pa_constraint, ['Tidak Ada Kendala', 'Sesuai SLA', 'Menunggu Investigasi Lapangan', '00 Tidak Ada Kendala']) ? $project->pa_constraint : '' }}"
                               placeholder="Tulis kendala spesifik..."
                               class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 hidden">
                        <p class="mt-1 text-xs text-gray-500">NULL dan "Tidak Ada Kendala" adalah kondisi berbeda. NULL = belum lapor, "Tidak Ada Kendala" = kondisi normal eksplisit.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Target RFS</label>
                        <input type="date" name="target_rfs" value="{{ $project->target_rfs?->format('Y-m-d') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Konfirmasi PTL</label>
                        <input type="text" name="ptl_confirmation" value="{{ $project->ptl_confirmation }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Disposisi PTL</label>
                        <input type="text" name="ptl_disposition" value="{{ $project->ptl_disposition }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status Pekerjaan</label>
                        <select name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="On Progress" {{ $project->status === 'On Progress' ? 'selected' : '' }}>On Progress</option>
                            <option value="Terkendala" {{ $project->status === 'Terkendala' ? 'selected' : '' }}>Terkendala</option>
                            <option value="Selesai" {{ $project->status === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end mt-6">
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold transition">
                        Simpan Progress
                    </button>
                </div>
            </form>
        </div>

        {{-- Note Weekly Form — Workflow Lock --}}
        @php
            $paIsEmpty = is_null($project->pa_constraint) || trim($project->pa_constraint) === '' || trim($project->pa_constraint) === '-' || trim($project->pa_constraint) === '----';
        @endphp
        <div class="bg-white shadow-sm sm:rounded-lg p-6 mb-6" x-data="{ paFilled: {{ $paIsEmpty ? 'false' : 'true' }} }">
            <h3 class="text-lg font-semibold mb-4">Note Weekly</h3>

            @if($paIsEmpty)
            <div class="mb-4 p-4 bg-amber-50 border border-amber-200 rounded-lg flex items-start gap-3">
                <svg class="h-5 w-5 text-amber-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <div>
                    <p class="text-sm font-bold text-amber-800">Workflow Lock Aktif</p>
                    <p class="text-sm text-amber-700">Note Weekly Progress terkunci karena Kendala PA belum diisi. Isi dan simpan Kendala PA terlebih dahulu.</p>
                </div>
            </div>
            @endif

            <form action="{{ route('projects.notes.store', $project) }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Note Weekly Kendala</label>
                        <textarea name="kendala" rows="3"
                                  class="mt-1 block w-full rounded-md shadow-sm {{ $paIsEmpty ? 'border-gray-200 bg-gray-100 cursor-not-allowed' : 'border-gray-300' }}"
                                  placeholder="{{ $paIsEmpty ? 'Isi Kendala PA terlebih dahulu.' : 'Tulis kendala mingguan...' }}"
                                  {{ $paIsEmpty ? 'disabled' : '' }}>{{ old('kendala') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Note Weekly Progress</label>
                        <textarea name="progress" rows="3"
                                  class="mt-1 block w-full rounded-md shadow-sm
                                  {{ $paIsEmpty ? 'border-gray-200 bg-gray-100 cursor-not-allowed' : 'border-gray-300' }}"
                                  placeholder="{{ $paIsEmpty ? 'Isi Kendala PA terlebih dahulu.' : 'Tulis progress mingguan...' }}"
                                  {{ $paIsEmpty ? 'disabled' : '' }}>{{ old('progress') }}</textarea>
                        <p class="mt-1 text-xs text-gray-500">Field ini terkunci jika Kendala PA belum terisi. Server-side validation tetap berlaku.</p>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="px-6 py-2 rounded-lg font-semibold transition {{ $paIsEmpty ? 'bg-gray-300 text-gray-500 cursor-not-allowed' : 'bg-emerald-600 text-white hover:bg-emerald-700' }}" {{ $paIsEmpty ? 'disabled' : '' }}>
                            Simpan Note Weekly
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Note Weekly History --}}
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4">Riwayat Note Weekly</h3>
            <div id="note-weekly-list" x-data="noteWeeklyHistory()" x-init="fetchNotes()">
                <template x-if="loading">
                    <div class="text-center py-8 text-slate-400">
                        <svg class="animate-spin h-6 w-6 mx-auto mb-2 text-blue-500" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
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
                                    <p class="text-[10px] font-bold text-red-500 uppercase tracking-widest mb-1">Kendala</p>
                                    <p class="text-sm text-slate-700" x-text="note.kendala"></p>
                                </div>
                            </template>
                            <template x-if="note.progress">
                                <div>
                                    <p class="text-[10px] font-bold text-emerald-500 uppercase tracking-widest mb-1">Progress</p>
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

<script>
// Kendala PA select/custom toggle
document.addEventListener('DOMContentLoaded', function() {
    const select = document.getElementById('pa-constraint-select');
    const custom = document.getElementById('pa-constraint-custom');
    if (select && custom) {
        function toggleCustom() {
            if (select.value === '__custom__') {
                custom.classList.remove('hidden');
                custom.setAttribute('name', 'pa_constraint');
                select.removeAttribute('name');
            } else {
                custom.classList.add('hidden');
                select.setAttribute('name', 'pa_constraint');
                custom.removeAttribute('name');
            }
        }
        toggleCustom();
        select.addEventListener('change', toggleCustom);
    }
});

function noteWeeklyHistory() {
    return {
        notes: [],
        loading: false,
        async fetchNotes() {
            this.loading = true;
            try {
                const response = await fetch('{{ route("projects.notes.index", $project) }}', {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await response.json();
                this.notes = data.notes;
            } catch (e) { console.error(e); }
            finally { this.loading = false; }
        }
    };
}
</script>
@endsection
