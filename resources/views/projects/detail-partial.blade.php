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
                <div class="flex justify-between p-4">
                    <span class="text-xs font-bold text-slate-400 uppercase">Customer</span>
                    <span class="text-sm font-black text-slate-900">{{ $project->customer_name }}</span>
                </div>
                <div class="flex justify-between p-4">
                    <span class="text-xs font-bold text-slate-400 uppercase">Produk</span>
                    <span class="text-sm font-bold text-slate-700">{{ $project->product_name ?? '-' }}</span>
                </div>
                <div class="flex justify-between p-4">
                    <span class="text-xs font-bold text-slate-400 uppercase">Wilayah</span>
                    <span class="text-sm font-bold text-slate-700">{{ $project->pic_sub_bidang ?? '-' }}</span>
                </div>
                <div class="flex flex-col p-4 gap-2">
                    <span class="text-xs font-bold text-slate-400 uppercase">Alamat</span>
                    <span class="text-sm font-medium text-slate-600 leading-relaxed">{{ $project->address ?? '-' }}</span>
                </div>
                <div class="flex justify-between p-4">
                    <span class="text-xs font-bold text-slate-400 uppercase">Jenis Mutasi</span>
                    <span class="text-sm font-bold text-slate-700">{{ $project->mutation_type ?? '-' }}</span>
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
                <div class="flex justify-between p-4">
                    <span class="text-xs font-bold text-slate-400 uppercase">Tanggal Dibuat</span>
                    <span class="text-sm font-bold text-slate-700">{{ $project->created_on?->format('d M Y') ?? '-' }}</span>
                </div>
                <div class="flex justify-between p-4 bg-blue-50/30">
                    <span class="text-xs font-black text-blue-600 uppercase">Target Aktivasi</span>
                    <span class="text-sm font-black text-blue-700">{{ $project->target_activation?->format('d M Y') ?? '-' }}</span>
                </div>
                <div class="flex justify-between p-4">
                    <span class="text-xs font-bold text-slate-400 uppercase">Target RFS</span>
                    <span class="text-sm font-bold text-slate-700">{{ $project->target_rfs?->format('d M Y') ?? '-' }}</span>
                </div>
                <div class="flex justify-between p-4">
                    <span class="text-xs font-bold text-slate-400 uppercase">Umur Proyek</span>
                    <span class="text-sm font-black text-slate-900">{{ $project->aging_days }} Hari</span>
                </div>
                @if($project->overdue_days > 0)
                <div class="flex justify-between p-4 bg-red-50/50">
                    <span class="text-xs font-black text-red-600 uppercase">Overdue</span>
                    <span class="text-sm font-black text-red-700">{{ $project->overdue_days }} Hari</span>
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

    {{-- Activity Log / Constraints --}}
    @if($project->constraints && $project->constraints->count() > 0)
    <div class="space-y-4">
        <h4 class="text-sm font-black text-slate-900 uppercase tracking-widest flex items-center gap-2">
            <svg class="h-4 w-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Riwayat Kendala
        </h4>
        <div class="space-y-3">
            @foreach($project->constraints()->latest()->get() as $constraint)
            <div class="relative pl-8 pb-4 last:pb-0">
                @if(!$loop->last)
                <div class="absolute left-3 top-6 bottom-0 w-px bg-slate-100"></div>
                @endif
                <div class="absolute left-0 top-1.5 h-6 w-6 rounded-full border-2 border-white bg-slate-100 flex items-center justify-center shadow-sm">
                    <div class="h-2 w-2 rounded-full @if($constraint->is_resolved) bg-emerald-500 @else bg-red-500 @endif"></div>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-black text-slate-900 uppercase tracking-tight">{{ $constraint->constraint_type }}</span>
                        <span class="text-[10px] font-bold text-slate-400">{{ $constraint->created_at->format('d M Y, H:i') }}</span>
                    </div>
                    <p class="text-sm text-slate-600 font-medium">{{ $constraint->description }}</p>
                    @if($constraint->is_resolved)
                    <div class="mt-3 pt-3 border-t border-slate-50 flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded bg-emerald-50 text-[10px] font-black text-emerald-700 uppercase tracking-widest">Resolved</span>
                        <span class="text-[10px] font-medium text-slate-400">{{ $constraint->resolved_at->format('d M Y') }}</span>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
