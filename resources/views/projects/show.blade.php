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
                            <dd class="text-sm text-gray-900 col-span-2">{{ ($project->ptl_confirmation === '0' || empty($project->ptl_confirmation)) ? '-' : $project->ptl_confirmation }}</dd>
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

        {{-- Note Weekly Section --}}
        <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold flex items-center gap-2">
                        <svg class="h-5 w-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Note Weekly
                    </h3>
                </div>

                {{-- Form Note Weekly (Admin/Officer/PTL) --}}
                @php
                    $canWrite = Auth::user()->isAdmin() || Auth::user()->isOfficer() || Auth::user()->isPTL();
                    $isPTL = Auth::user()->isPTL();
                    $paIsEmpty = is_null($project->pa_constraint) || trim($project->pa_constraint) === '' || trim($project->pa_constraint) === '-' || trim($project->pa_constraint) === '----';
                    $isLocked = $isPTL && $paIsEmpty;
                @endphp

                @if($canWrite)
                <div class="mb-6 rounded-2xl border border-slate-100 overflow-hidden" id="showNoteFormCard">
                    @if($isLocked)
                    <div class="px-5 py-3 bg-amber-50 border-b border-amber-100 flex items-center gap-2.5">
                        <svg class="h-4 w-4 text-amber-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <p class="text-xs font-bold text-amber-700">Workflow Lock — Isi Kendala PA terlebih dahulu untuk membuka Note Weekly.</p>
                    </div>
                    @endif

                    <div class="p-5 space-y-3" x-data="noteWeeklyForm()" x-cloak>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Kendala Mingguan</label>
                            <textarea x-model="kendala" rows="2" placeholder="{{ $isLocked ? 'Terkunci — isi Kendala PA dulu' : 'Tulis kendala yang dihadapi minggu ini...' }}"
                                class="block w-full rounded-xl text-sm font-medium placeholder-slate-300 transition-all {{ $isLocked ? 'bg-slate-50 border-slate-100 text-slate-400 cursor-not-allowed' : 'bg-slate-50 border-transparent focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-slate-900' }}"
                                {{ $isLocked ? 'disabled' : '' }}></textarea>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Progress Mingguan</label>
                            <textarea x-model="progress" rows="2" placeholder="{{ $isLocked ? 'Terkunci — isi Kendala PA dulu' : 'Tulis progress pekerjaan minggu ini...' }}"
                                class="block w-full rounded-xl text-sm font-medium placeholder-slate-300 transition-all {{ $isLocked ? 'bg-slate-50 border-slate-100 text-slate-400 cursor-not-allowed' : 'bg-slate-50 border-transparent focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-slate-900' }}"
                                {{ $isLocked ? 'disabled' : '' }}></textarea>
                        </div>
                        <div class="flex items-center justify-between pt-1">
                            <span x-text="statusMsg" :class="statusClass" class="text-xs font-medium"></span>
                            <button @click="submitNote()" :disabled="submitting || {{ $isLocked ? 'true' : 'false' }}"
                                class="inline-flex items-center gap-1.5 px-5 py-2 rounded-xl text-xs font-black uppercase tracking-widest transition-all {{ $isLocked ? 'bg-slate-100 text-slate-400 cursor-not-allowed' : 'bg-indigo-600 text-white hover:bg-indigo-700 shadow-sm shadow-indigo-100 hover:shadow-indigo-200' }}">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                <span x-text="submitting ? 'Mengirim...' : 'Kirim Note'"></span>
                            </button>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Riwayat Note Weekly --}}
                <div x-data="noteWeeklyHistory()" x-init="fetchNotes()">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Riwayat Catatan</span>
                        <span class="text-[10px] font-bold text-slate-300" x-text="notes.length + ' catatan'"></span>
                    </div>

                    <template x-if="loading">
                        <div class="text-center py-8">
                            <svg class="animate-spin h-6 w-6 mx-auto mb-2 text-indigo-500" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </div>
                    </template>
                    <template x-if="!loading && notes.length === 0">
                        <div class="flex flex-col items-center justify-center py-10 text-center rounded-2xl border border-dashed border-slate-200">
                            <div class="h-12 w-12 rounded-xl bg-slate-50 flex items-center justify-center mb-3">
                                <svg class="h-6 w-6 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </div>
                            <p class="text-sm font-bold text-slate-400">Belum ada catatan mingguan</p>
                            <p class="text-xs font-medium text-slate-300 mt-0.5">Catatan pertama akan muncul di sini.</p>
                        </div>
                    </template>

                    <div class="space-y-3">
                        <template x-for="note in notes" :key="note.id">
                            <div class="rounded-2xl border border-slate-100 p-5 hover:border-slate-200 hover:shadow-sm transition-all">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center gap-2.5">
                                        <div class="h-7 w-7 rounded-lg bg-indigo-100 flex items-center justify-center">
                                            <span class="text-[10px] font-black text-indigo-600" x-text="note.user_name.substring(0,2).toUpperCase()"></span>
                                        </div>
                                        <div>
                                            <span class="text-xs font-black text-slate-900" x-text="note.user_name"></span>
                                            <span class="text-[10px] font-bold text-slate-300 ml-1.5 px-1.5 py-0.5 bg-slate-50 rounded" x-text="note.user_role"></span>
                                        </div>
                                    </div>
                                    <span class="text-[10px] font-bold text-slate-300" x-text="note.created_at_relative" :title="note.created_at"></span>
                                </div>
                                <template x-if="note.kendala">
                                    <div class="mb-2.5">
                                        <div class="flex items-center gap-1.5 mb-1">
                                            <div class="w-1.5 h-1.5 rounded-full bg-red-400"></div>
                                            <span class="text-[9px] font-black text-red-500 uppercase tracking-[0.15em]">Kendala</span>
                                        </div>
                                        <p class="text-sm font-medium text-slate-600 leading-relaxed pl-3" x-text="note.kendala"></p>
                                    </div>
                                </template>
                                <template x-if="note.progress">
                                    <div>
                                        <div class="flex items-center gap-1.5 mb-1">
                                            <div class="w-1.5 h-1.5 rounded-full bg-emerald-400"></div>
                                            <span class="text-[9px] font-black text-emerald-500 uppercase tracking-[0.15em]">Progress</span>
                                        </div>
                                        <p class="text-sm font-medium text-slate-600 leading-relaxed pl-3" x-text="note.progress"></p>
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

<script>
function noteWeeklyForm() {
    return {
        kendala: '',
        progress: '',
        submitting: false,
        statusMsg: '',
        statusClass: 'text-slate-400',

        async submitNote() {
            if (!this.kendala.trim() && !this.progress.trim()) {
                this.statusMsg = 'Isi minimal salah satu field.';
                this.statusClass = 'text-xs font-medium text-red-500';
                return;
            }

            this.submitting = true;
            this.statusMsg = '';

            try {
                const response = await fetch('{{ route("projects.notes.store", $project) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({
                        kendala: this.kendala.trim(),
                        progress: this.progress.trim(),
                    })
                });

                if (!response.ok) {
                    const errData = await response.json();
                    throw errData;
                }

                const data = await response.json();
                if (data.success) {
                    this.statusMsg = '✓ Note berhasil disimpan!';
                    this.statusClass = 'text-xs font-bold text-emerald-600';
                    this.kendala = '';
                    this.progress = '';

                    // Refresh the notes list
                    const historyEl = document.querySelector('[x-data="noteWeeklyHistory()"]');
                    if (historyEl && historyEl.__x) {
                        historyEl.__x.$data.fetchNotes();
                    }
                }
            } catch (err) {
                let msg = 'Gagal menyimpan note.';
                if (err.errors) {
                    msg = Object.values(err.errors).flat().join(' ');
                } else if (err.message) {
                    msg = err.message;
                }
                this.statusMsg = msg;
                this.statusClass = 'text-xs font-bold text-red-500';
            } finally {
                this.submitting = false;
            }
        }
    };
}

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

