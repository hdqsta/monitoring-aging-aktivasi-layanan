<div data-project-number="{{ $project->project_number }}"></div>

<div class="space-y-8">
    {{-- Status Banner --}}
    <div class="flex items-center justify-between p-6 rounded-2xl bg-slate-50 border border-slate-100">
        <div class="flex items-center gap-4">
            <div class="h-12 w-12 rounded-xl flex items-center justify-center 
                @if($project->status === 'Selesai') bg-emerald-100 text-emerald-600 
                @elseif($project->status === 'Terkendala') bg-red-100 text-red-600 
                @else bg-amber-100 text-amber-600 @endif">
                @if($project->status === 'Selesai')
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                @elseif($project->status === 'Terkendala')
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                @else
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                @endif
            </div>
            <div>
                <p class="text-xs font-black text-slate-400 uppercase tracking-widest">Status Proyek</p>
                <p class="text-lg font-black text-slate-900">{{ $project->status }}</p>
            </div>
        </div>
        <div class="text-right">
            <p class="text-xs font-black text-slate-400 uppercase tracking-widest">Aging Level</p>
            @php
                $agingColors = [
                    'On Track' => 'text-emerald-600 bg-emerald-50 border-emerald-100',
                    'Warning' => 'text-amber-600 bg-amber-50 border-amber-100',
                    'Critical' => 'text-orange-600 bg-orange-50 border-orange-100',
                    'Overdue' => 'text-red-600 bg-red-50 border-red-100'
                ];
                $agingClass = $agingColors[$project->aging_level] ?? 'text-slate-600 bg-slate-50 border-slate-100';
            @endphp
            <span class="inline-flex items-center px-3 py-1 mt-1 rounded-full text-xs font-black uppercase tracking-widest border {{ $agingClass }}">
                {{ $project->aging_level }}
            </span>
        </div>
    </div>

    {{-- Info Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        {{-- Informasi Utama --}}
        <div class="space-y-4">
            <h4 class="text-sm font-black text-slate-900 uppercase tracking-widest flex items-center gap-2">
                <svg class="h-4 w-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Informasi Utama
            </h4>
            <div class="bg-white rounded-2xl border border-slate-100 divide-y divide-slate-50 overflow-hidden shadow-sm">
                <div class="flex justify-between items-start p-4 gap-4">
                    <span class="text-xs font-bold text-slate-400 uppercase flex-shrink-0 mt-0.5">Customer</span>
                    <span class="text-sm font-black text-slate-900 text-right break-words max-w-[70%]">{{ $project->customer_name }}</span>
                </div>
                <div class="flex justify-between items-start p-4 gap-4">
                    <span class="text-xs font-bold text-slate-400 uppercase flex-shrink-0 mt-0.5">Produk</span>
                    <span class="text-sm font-bold text-slate-700 text-right break-words max-w-[70%]">{{ $project->product_name ?? '-' }}</span>
                </div>
                <div class="flex justify-between items-start p-4 gap-4">
                    <span class="text-xs font-bold text-slate-400 uppercase flex-shrink-0 mt-0.5">Wilayah</span>
                    <span class="text-sm font-bold text-slate-700 text-right break-words max-w-[70%]">{{ $project->pic_sub_bidang ?? '-' }}</span>
                </div>
                <div class="flex flex-col p-4 gap-2">
                    <span class="text-xs font-bold text-slate-400 uppercase">Alamat</span>
                    <span class="text-sm font-medium text-slate-600 leading-relaxed">{{ $project->address ?? '-' }}</span>
                </div>
                <div class="flex justify-between items-start p-4 gap-4">
                    <span class="text-xs font-bold text-slate-400 uppercase flex-shrink-0 mt-0.5">Jenis Mutasi</span>
                    <span class="text-sm font-bold text-slate-700 text-right break-words max-w-[70%]">{{ $project->mutation_type ?? '-' }}</span>
                </div>
            </div>
        </div>

        {{-- Timeline & Target --}}
        <div class="space-y-4">
            <h4 class="text-sm font-black text-slate-900 uppercase tracking-widest flex items-center gap-2">
                <svg class="h-4 w-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 00-2 2z"/></svg>
                Timeline & Target
            </h4>
            <div class="bg-white rounded-2xl border border-slate-100 divide-y divide-slate-50 overflow-hidden shadow-sm">
                <div class="flex justify-between items-start p-4 gap-4">
                    <span class="text-xs font-bold text-slate-400 uppercase flex-shrink-0 mt-0.5">Tanggal Dibuat</span>
                    <span class="text-sm font-bold text-slate-700 text-right break-words max-w-[70%]">{{ $project->created_on?->format('d M Y') ?? '-' }}</span>
                </div>
                <div class="flex justify-between items-start p-4 gap-4 bg-blue-50/30">
                    <span class="text-xs font-black text-blue-600 uppercase flex-shrink-0 mt-0.5">Target Aktivasi</span>
                    <span class="text-sm font-black text-blue-700 text-right break-words max-w-[70%]">{{ $project->target_activation?->format('d M Y') ?? '-' }}</span>
                </div>
                <div class="flex justify-between items-start p-4 gap-4">
                    <span class="text-xs font-bold text-slate-400 uppercase flex-shrink-0 mt-0.5">Target RFS</span>
                    <span class="text-sm font-bold text-slate-700 text-right break-words max-w-[70%]">{{ $project->target_rfs?->format('d M Y') ?? '-' }}</span>
                </div>
                <div class="flex justify-between items-start p-4 gap-4">
                    <span class="text-xs font-bold text-slate-400 uppercase flex-shrink-0 mt-0.5">Umur Proyek</span>
                    <span class="text-sm font-black text-slate-900 text-right break-words max-w-[70%]">{{ $project->aging_days }} Hari</span>
                </div>
                @if($project->overdue_days > 0)
                <div class="flex justify-between items-start p-4 gap-4 bg-red-50/50">
                    <span class="text-xs font-black text-red-600 uppercase flex-shrink-0 mt-0.5">Overdue</span>
                    <span class="text-sm font-black text-red-700 text-right break-words max-w-[70%]">{{ $project->overdue_days }} Hari</span>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Koordinasi PTL & Status PA --}}
    <div class="space-y-4">
        <h4 class="text-sm font-black text-slate-900 uppercase tracking-widest flex items-center gap-2">
            <svg class="h-4 w-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            Koordinasi & Teknis
        </h4>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Nama PTL</p>
                <p class="text-sm font-black text-slate-900">{{ $project->ptl_name ?? '-' }}</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Status PA</p>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-[10px] font-black bg-blue-50 text-blue-700 uppercase tracking-wider border border-blue-100">
                    {{ $project->pa_status ?? '-' }}
                </span>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Status Instalasi</p>
                <p class="text-sm font-bold text-slate-700">{{ $project->installation_status ?? '-' }}</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Kendala PA</p>
            @if($project->pa_constraint)
                <div class="flex items-start gap-3 p-4 bg-red-50 rounded-xl border border-red-100">
                    <svg class="h-5 w-5 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <p class="text-sm font-bold text-red-700 leading-relaxed">{{ $project->pa_constraint }}</p>
                </div>
            @else
                <p class="text-sm font-medium text-slate-400 italic">Tidak ada kendala yang tercatat.</p>
            @endif
        </div>
    </div>

    {{-- Note Weekly Section --}}
    <div class="space-y-4">
        <h4 class="text-sm font-black text-slate-900 uppercase tracking-widest flex items-center gap-2">
            <svg class="h-4 w-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            Note Weekly
        </h4>

        {{-- Form Note Weekly (Admin/Officer/PTL) --}}
        @auth
        @php
            $canWrite = Auth::user()->isAdmin() || Auth::user()->isOfficer() || Auth::user()->isPTL();
            $isPTL = Auth::user()->isPTL();
            $paIsEmpty = is_null($project->pa_constraint) || trim($project->pa_constraint) === '' || trim($project->pa_constraint) === '-' || trim($project->pa_constraint) === '----';
            $isLocked = $isPTL && $paIsEmpty;
        @endphp

        @if($canWrite)
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden" id="noteWeeklyFormCard-{{ $project->id }}">
            @if($isLocked)
            <div class="px-5 py-3 bg-amber-50 border-b border-amber-100 flex items-center gap-2.5">
                <svg class="h-4 w-4 text-amber-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                <p class="text-xs font-bold text-amber-700">Workflow Lock — Isi Kendala PA terlebih dahulu untuk membuka Note Weekly.</p>
            </div>
            @endif

            <div class="p-5 space-y-3">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Kendala Mingguan</label>
                    <textarea id="noteKendala-{{ $project->id }}" rows="2" placeholder="{{ $isLocked ? 'Terkunci — isi Kendala PA dulu' : 'Tulis kendala yang dihadapi minggu ini...' }}"
                        class="block w-full rounded-xl text-sm font-medium placeholder-slate-300 transition-all {{ $isLocked ? 'bg-slate-50 border-slate-100 text-slate-400 cursor-not-allowed' : 'bg-slate-50 border-transparent focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-slate-900' }}"
                        {{ $isLocked ? 'disabled' : '' }}></textarea>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Progress Mingguan</label>
                    <textarea id="noteProgress-{{ $project->id }}" rows="2" placeholder="{{ $isLocked ? 'Terkunci — isi Kendala PA dulu' : 'Tulis progress pekerjaan minggu ini...' }}"
                        class="block w-full rounded-xl text-sm font-medium placeholder-slate-300 transition-all {{ $isLocked ? 'bg-slate-50 border-slate-100 text-slate-400 cursor-not-allowed' : 'bg-slate-50 border-transparent focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-slate-900' }}"
                        {{ $isLocked ? 'disabled' : '' }}></textarea>
                </div>
                <div class="flex items-center justify-between pt-1">
                    <span id="noteStatus-{{ $project->id }}" class="text-xs font-medium text-slate-400"></span>
                    <button onclick="submitNoteWeekly({{ $project->id }})"
                        class="inline-flex items-center gap-1.5 px-5 py-2 rounded-xl text-xs font-black uppercase tracking-widest transition-all {{ $isLocked ? 'bg-slate-100 text-slate-400 cursor-not-allowed' : 'bg-indigo-600 text-white hover:bg-indigo-700 shadow-sm shadow-indigo-100 hover:shadow-indigo-200' }}"
                        {{ $isLocked ? 'disabled' : '' }} id="noteSubmitBtn-{{ $project->id }}">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        Kirim Note
                    </button>
                </div>
            </div>
        </div>
        @endif
        @endauth

        {{-- Riwayat Note Weekly --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="px-5 py-3 bg-slate-50/80 border-b border-slate-100 flex items-center justify-between">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Riwayat Catatan</span>
                <span class="text-[10px] font-bold text-slate-300">{{ $project->noteWeeklies->count() }} catatan</span>
            </div>

            <div class="divide-y divide-slate-50" id="noteWeeklyList-{{ $project->id }}">
                @forelse($project->noteWeeklies as $note)
                <div class="p-5 hover:bg-slate-50/50 transition-colors">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-2.5">
                            <div class="h-7 w-7 rounded-lg bg-indigo-100 flex items-center justify-center">
                                <span class="text-[10px] font-black text-indigo-600">{{ strtoupper(substr($note->user->name ?? '?', 0, 2)) }}</span>
                            </div>
                            <div>
                                <span class="text-xs font-black text-slate-900">{{ $note->user->name ?? '-' }}</span>
                                <span class="text-[10px] font-bold text-slate-300 ml-1.5 px-1.5 py-0.5 bg-slate-50 rounded">{{ $note->user->role ?? '-' }}</span>
                            </div>
                        </div>
                        <span class="text-[10px] font-bold text-slate-300" title="{{ $note->created_at->format('d M Y, H:i') }}">{{ $note->created_at->diffForHumans() }}</span>
                    </div>
                    @if($note->kendala)
                    <div class="mb-2.5">
                        <div class="flex items-center gap-1.5 mb-1">
                            <div class="w-1.5 h-1.5 rounded-full bg-red-400"></div>
                            <span class="text-[9px] font-black text-red-500 uppercase tracking-[0.15em]">Kendala</span>
                        </div>
                        <p class="text-sm font-medium text-slate-600 leading-relaxed pl-3">{{ $note->kendala }}</p>
                    </div>
                    @endif
                    @if($note->progress)
                    <div>
                        <div class="flex items-center gap-1.5 mb-1">
                            <div class="w-1.5 h-1.5 rounded-full bg-emerald-400"></div>
                            <span class="text-[9px] font-black text-emerald-500 uppercase tracking-[0.15em]">Progress</span>
                        </div>
                        <p class="text-sm font-medium text-slate-600 leading-relaxed pl-3">{{ $note->progress }}</p>
                    </div>
                    @endif
                </div>
                @empty
                <div class="flex flex-col items-center justify-center py-10 text-center">
                    <div class="h-12 w-12 rounded-xl bg-slate-50 flex items-center justify-center mb-3">
                        <svg class="h-6 w-6 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </div>
                    <p class="text-sm font-bold text-slate-400">Belum ada catatan mingguan</p>
                    <p class="text-xs font-medium text-slate-300 mt-0.5">Catatan pertama akan muncul di sini.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
function submitNoteWeekly(projectId) {
    const kendala = document.getElementById('noteKendala-' + projectId);
    const progress = document.getElementById('noteProgress-' + projectId);
    const statusEl = document.getElementById('noteStatus-' + projectId);
    const btn = document.getElementById('noteSubmitBtn-' + projectId);

    if (!kendala.value.trim() && !progress.value.trim()) {
        statusEl.textContent = 'Isi minimal salah satu field.';
        statusEl.className = 'text-xs font-medium text-red-500';
        return;
    }

    btn.disabled = true;
    btn.textContent = 'Mengirim...';
    statusEl.textContent = '';

    fetch(`/projects/${projectId}/notes`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: JSON.stringify({
            kendala: kendala.value.trim(),
            progress: progress.value.trim(),
        })
    })
    .then(response => {
        if (!response.ok) throw response;
        return response.json();
    })
    .then(data => {
        if (data.success) {
            statusEl.textContent = '✓ Note berhasil disimpan!';
            statusEl.className = 'text-xs font-bold text-emerald-600';
            kendala.value = '';
            progress.value = '';

            // Reload the detail modal content to show the new note
            openDetailModal(projectId);
        }
    })
    .catch(async (err) => {
        let msg = 'Gagal menyimpan note.';
        try {
            const data = await err.json();
            if (data.errors) {
                msg = Object.values(data.errors).flat().join(' ');
            } else if (data.message) {
                msg = data.message;
            }
        } catch(e) {}
        statusEl.textContent = msg;
        statusEl.className = 'text-xs font-bold text-red-500';
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg> Kirim Note';
    });
}
</script>

