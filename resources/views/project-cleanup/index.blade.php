@extends('layouts.app')

@section('title', 'Pembersihan Data Proyek')

@section('content')
<div class="py-12 bg-slate-50 min-h-screen font-inter">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center space-x-4">
                <div class="p-3 bg-blue-600 rounded-2xl shadow-lg shadow-blue-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Pembersihan Data Proyek</h1>
                    <p class="text-slate-500 mt-1 font-medium">Lakukan pembersihan data proyek secara massal berdasarkan pengelompokan wilayah.</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                @if(Auth::user()->isAdmin())
                <a href="{{ route('region-mappings.index') }}" class="inline-flex items-center px-6 py-3 border border-slate-200 text-sm font-bold rounded-2xl shadow-sm text-slate-700 bg-white hover:bg-slate-50 transition-all transform hover:scale-[1.02] active:scale-[0.98]">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    Kamus Pemetaan
                </a>
                <form id="backupAllForm" action="{{ route('project-cleanup.backup-all') }}" method="POST" class="inline-block">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-6 py-3 border border-transparent text-sm font-bold rounded-2xl shadow-lg shadow-blue-200 text-white bg-blue-600 hover:bg-blue-700 transition-all transform hover:scale-[1.02] active:scale-[0.98]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Backup Seluruh Proyek
                    </button>
                </form>
                <form id="deleteAllForm" action="{{ route('projects.delete-all') }}" method="POST" class="inline-block">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="backup" id="deleteAllBackup" value="0">
                    <button type="button" onclick="confirmDeleteAll()" class="inline-flex items-center px-6 py-3 border border-transparent text-sm font-bold rounded-2xl shadow-lg shadow-red-200 text-white bg-red-600 hover:bg-red-700 transition-all transform hover:scale-[1.02] active:scale-[0.98]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Hapus Seluruh Proyek
                    </button>
                </form>
                @endif
            </div>
        </div>



        <!-- Region List Container -->
        <div class="bg-white rounded-[24px] shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50/50">
                        <tr>
                            <th scope="col" class="px-8 py-5 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">
                                Wilayah (PIC Sub Bidang)
                            </th>
                            <th scope="col" class="px-8 py-5 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">
                                Jumlah Proyek Terkait
                            </th>
                            <th scope="col" class="px-8 py-5 text-right text-xs font-bold text-slate-500 uppercase tracking-widest">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-100">
                        @forelse($regions as $region)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-8 py-5 whitespace-nowrap">
                                <div class="text-sm font-semibold text-slate-900 group-hover:text-blue-600 transition-colors">
                                    {{ $region->pic_sub_bidang }}
                                </div>
                            </td>
                            <td class="px-8 py-5 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-700/10">
                                    {{ $region->project_count }} Proyek
                                </span>
                            </td>
                            <td class="px-8 py-5 whitespace-nowrap text-right">
                                <x-dropdown align="right" width="48">
                                    <x-slot name="trigger">
                                        <button class="inline-flex items-center text-sm font-bold text-slate-700 hover:text-slate-900 transition-colors px-3 py-2 rounded-xl border border-slate-100 bg-white">
                                            Aksi
                                            <svg class="ml-2 h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                        </button>
                                    </x-slot>
                                    <x-slot name="content">
                                        <a href="#" onclick="openManageModal('{{ base64_encode($region->pic_sub_bidang) }}', '{{ $region->pic_sub_bidang }}', {{ $region->project_count }}); return false;" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Kelola Pembersihan</a>
                                        <a href="#" onclick="window.location.href='{{ route('projects.index', ['wilayah' => $region->pic_sub_bidang]) }}'; return false;" class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Lihat Proyek</a>
                                        @if(Auth::user()->isAdmin())
                                        <form action="{{ route('project-cleanup.backup-region', base64_encode($region->pic_sub_bidang)) }}" method="POST" class="inline-block w-full">
                                            @csrf
                                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-blue-600 hover:bg-slate-50">Backup Proyek Wilayah</button>
                                        </form>
                                        <form action="{{ route('project-cleanup.destroy', base64_encode($region->pic_sub_bidang)) }}" method="POST" class="destroy-region-form inline-block w-full">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="backup" value="0" class="destroy-region-backup">
                                            <button type="button" onclick="confirmDestroyRegion(this, '{{ $region->pic_sub_bidang }}')" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-slate-50">Hapus Proyek Wilayah</button>
                                        </form>
                                        @endif
                                    </x-slot>
                                </x-dropdown>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-8 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="p-4 bg-slate-50 rounded-full mb-4">
                                        <svg class="h-10 w-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 20l-5.447-2.724A2 2 0 013 15.483V8.517a2 2 0 011.553-1.943L9 5.236m0 14.764L15 17m-6 3V5.236M15 17l5.447 2.724A2 2 0 0021 17.917V10.94c0-.702-.366-1.353-1.01-1.674L15 6.472m0 10.528V6.472m0 0L9 5.236" />
                                        </svg>
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-900">Belum ada data proyek</h3>
                                    <p class="text-sm text-slate-500 mt-1">Data akan muncul secara otomatis saat proyek di-import.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Management Modal -->
<div id="manageModal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" aria-hidden="true" onclick="closeModal()"></div>

        <!-- Modal Centerer -->
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <!-- Modal Content -->
        <div class="inline-block align-bottom bg-white rounded-[32px] text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full border border-slate-100">
            <div class="bg-white px-8 pt-8 pb-4">
                <div class="flex items-start justify-between mb-6">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 bg-red-50 rounded-2xl text-red-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-extrabold text-slate-900" id="modal-title">Pembersihan Proyek Wilayah</h3>
                            <p class="text-sm font-medium text-slate-500 mt-0.5" id="regionNameHeader"></p>
                        </div>
                    </div>
                    <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600 transition-colors p-2 hover:bg-slate-50 rounded-xl">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="mb-6">
                    <div class="flex items-center justify-between mb-3 px-1">
                        <span class="text-sm font-bold text-slate-900">Daftar Proyek (<span id="projectCountLabel">0</span>)</span>
                        <span id="selectedCountDisplay" class="text-sm font-medium text-slate-500 ml-3">0 terpilih</span>
                        
                        <label class="flex items-center cursor-pointer group">
                            <div class="relative inline-flex items-center">
                                <input type="checkbox" id="selectAll" class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                            </div>
                            <span class="ml-3 text-sm font-bold text-slate-600 group-hover:text-slate-900 transition-colors">Pilih Semua</span>
                        </label>
                    </div>

                    {{-- Search inside modal for quick filtering --}}
                    <div class="mb-3">
                        <input type="text" id="projectSearch" placeholder="Cari IDPA atau customer..." class="w-full py-2 px-3 rounded-xl bg-slate-50 border border-slate-100 text-sm" />
                    </div>

                    <form id="deleteForm" method="POST">
                        @csrf
                        <input type="hidden" name="_method" id="formMethod" value="PUT">
                        <input type="hidden" name="backup" id="deleteSelectedBackup" value="0">
                        <div id="projectList" class="bg-slate-50/50 rounded-2xl border border-slate-100 divide-y divide-slate-100 max-h-[350px] overflow-y-auto px-4 py-2 scrollbar-thin scrollbar-thumb-slate-200 scrollbar-track-transparent">
                            <!-- Projects will be loaded here via JS -->
                            <div class="flex items-center justify-center py-12">
                                <svg class="animate-spin h-8 w-8 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-slate-50/50 px-8 py-6 flex flex-col sm:flex-row-reverse gap-3 border-t border-slate-100">
                <button 
                    type="button" 
                    onclick="confirmDeleteSelected()"
                    class="w-full sm:w-auto inline-flex justify-center items-center px-6 py-3 border border-transparent text-sm font-bold rounded-2xl shadow-lg shadow-red-200 text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all transform hover:scale-[1.02] active:scale-[0.98]"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    Hapus Terpilih
                </button>
                <button 
                    type="button" 
                    onclick="submitBackupSelected()"
                    class="w-full sm:w-auto inline-flex justify-center items-center px-6 py-3 border border-transparent text-sm font-bold rounded-2xl shadow-lg shadow-blue-200 text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all transform hover:scale-[1.02] active:scale-[0.98]"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Backup Terpilih
                </button>
                <button 
                    type="button" 
                    onclick="closeModal()"
                    class="w-full sm:w-auto inline-flex justify-center items-center px-6 py-3 border border-slate-200 text-sm font-bold rounded-2xl text-slate-600 bg-white hover:bg-slate-50 focus:outline-none transition-all"
                >
                    Batal
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let allRegionProjects = [];

    function updateSelectedCount() {
        const projectList = document.getElementById('projectList');
        const selectedCountDisplay = document.getElementById('selectedCountDisplay');
        if (!projectList) return;

        const checkboxes = projectList.querySelectorAll('.project-checkbox');
        const selectedCount = projectList.querySelectorAll('.project-checkbox:checked').length;

        if (selectedCountDisplay) {
            selectedCountDisplay.textContent = `${selectedCount} terpilih`;
        }

        const selectAll = document.getElementById('selectAll');
        if (selectAll) {
            selectAll.checked = (checkboxes.length > 0 && selectedCount === checkboxes.length);
            selectAll.indeterminate = (selectedCount > 0 && selectedCount < checkboxes.length);
        }
    }

    function renderProjectList(projects) {
        const projectList = document.getElementById('projectList');
        if (!projectList) return;

        if (!projects || projects.length === 0) {
            projectList.innerHTML = `
                <div class="py-12 text-center">
                    <p class="text-sm font-bold text-slate-400 uppercase tracking-widest">Tidak ada proyek</p>
                </div>
            `;
            updateSelectedCount();
            return;
        }

        projectList.innerHTML = projects.map(p => `
            <label class="flex items-center py-4 px-2 hover:bg-slate-100/50 cursor-pointer transition-colors group rounded-xl">
                <div class="relative flex items-center">
                    <input type="checkbox" name="project_ids[]" value="${p.id}" class="project-checkbox h-5 w-5 rounded-lg border-slate-300 text-blue-600 focus:ring-blue-600 transition-all">
                </div>
                <div class="ml-4 flex flex-col">
                    <span class="text-sm font-bold text-slate-900 group-hover:text-blue-600 transition-colors">${p.project_number}</span>
                    <span class="text-xs font-medium text-slate-500">${p.customer_name}</span>
                </div>
            </label>
        `).join('');

        updateSelectedCount();
    }

    function openManageModal(encodedName, rawName, count) {
        const modal = document.getElementById('manageModal');
        const regionHeader = document.getElementById('regionNameHeader');
        const countLabel = document.getElementById('projectCountLabel');
        const form = document.getElementById('deleteForm');
        const projectList = document.getElementById('projectList');
        const selectAll = document.getElementById('selectAll');
        const searchInput = document.getElementById('projectSearch');

        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');

        regionHeader.textContent = `Wilayah: ${rawName}`;
        countLabel.textContent = `${count} Proyek`;
        form.action = `/project-cleanup/${encodedName}`;

        if (selectAll) { selectAll.checked = false; selectAll.indeterminate = false; }
        if (searchInput) { searchInput.value = ''; }

        // Show loader
        projectList.innerHTML = `
            <div class="flex items-center justify-center py-12">
                <svg class="animate-spin h-8 w-8 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </div>
        `;

        fetch(`/project-cleanup/${encodedName}/projects`)
            .then(response => response.json())
            .then(projects => {
                allRegionProjects = projects;
                renderProjectList(allRegionProjects);
            })
            .catch(error => {
                console.error('Error fetching projects:', error);
                projectList.innerHTML = `
                    <div class="py-12 text-center text-red-500">
                        <p class="text-sm font-bold">Gagal memuat daftar proyek</p>
                    </div>
                `;
            });

        if (searchInput) {
            searchInput.oninput = function() {
                const q = this.value.trim().toLowerCase();
                if (!q) return renderProjectList(allRegionProjects);
                const filtered = allRegionProjects.filter(p => (p.project_number || '').toLowerCase().includes(q) || (p.customer_name || '').toLowerCase().includes(q));
                renderProjectList(filtered);
            };
        }

        if (selectAll) {
            selectAll.onchange = function() {
                const checkboxes = document.querySelectorAll('#projectList .project-checkbox');
                checkboxes.forEach(cb => cb.checked = this.checked);
                updateSelectedCount();
            };
        }

        if (projectList) {
            projectList.onchange = function(e) {
                if (e.target && e.target.classList && e.target.classList.contains('project-checkbox')) {
                    updateSelectedCount();
                }
            };
        }
    }

    function confirmDeleteAll() {
        const form = document.getElementById('deleteAllForm');
        
        Swal.fire({
            title: 'Hapus Seluruh Data Proyek',
            text: 'Apakah Anda yakin ingin menghapus SELURUH data proyek di semua wilayah? Tindakan ini tidak dapat dibatalkan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#DC2626',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Ya, Hapus Semua!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Secondary check for all deletion
                Swal.fire({
                    title: 'Konfirmasi Terakhir',
                    text: 'KONFIRMASI TERAKHIR: Anda akan menghapus semua data. Tindakan ini tidak dapat dibatalkan. Lanjutkan?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#DC2626',
                    cancelButtonColor: '#6B7280',
                    confirmButtonText: 'Ya, Hapus Permanen',
                    cancelButtonText: 'Batal'
                }).then((secondResult) => {
                    if (secondResult.isConfirmed) {
                        form.submit();
                    }
                });
            }
        });
    }

    function confirmDestroyRegion(button, regionName) {
        const form = button.closest('.destroy-region-form');
        
        Swal.fire({
            title: 'Hapus Proyek Wilayah',
            text: `Apakah Anda yakin ingin menghapus seluruh proyek di wilayah "${regionName}"? Tindakan ini tidak dapat dibatalkan.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#DC2626',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Ya, Hapus Wilayah!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }

    function confirmDeleteSelected() {
        const form = document.getElementById('deleteForm');
        const checkedCount = form.querySelectorAll('.project-checkbox:checked').length;
        
        if (checkedCount === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Tidak Ada Pilihan',
                text: 'Pilih setidaknya satu proyek untuk dihapus.',
                confirmButtonColor: '#2563EB'
            });
            return;
        }

        // Reset action and method just in case
        const actionParts = form.action.split('/backup-selected');
        form.action = actionParts[0];
        
        const methodInput = document.getElementById('formMethod');
        if (methodInput) {
            methodInput.value = 'PUT';
        }

        Swal.fire({
            title: 'Hapus Proyek Terpilih',
            text: `Apakah Anda yakin ingin menghapus ${checkedCount} proyek terpilih? Tindakan ini tidak dapat dibatalkan.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#DC2626',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const backupInput = document.getElementById('deleteSelectedBackup');
                if (backupInput) {
                    backupInput.value = '0';
                }
                form.submit();
            }
        });
    }

    function submitBackupSelected() {
        const form = document.getElementById('deleteForm');
        const checkedCount = form.querySelectorAll('.project-checkbox:checked').length;
        
        if (checkedCount === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Tidak Ada Pilihan',
                text: 'Pilih setidaknya satu proyek untuk dibackup.',
                confirmButtonColor: '#2563EB'
            });
            return;
        }

        // Redirect to backup-selected endpoint
        const actionParts = form.action.split('/backup-selected');
        form.action = actionParts[0] + '/backup-selected';
        
        const methodInput = document.getElementById('formMethod');
        if (methodInput) {
            methodInput.value = 'POST';
        }

        form.submit();
    }

    function closeModal() {
        const modal = document.getElementById('manageModal');
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }
</script>

<style>
    .font-inter { font-family: 'Inter', sans-serif; }
    
    /* Custom scrollbar for project list */
    #projectList::-webkit-scrollbar {
        width: 6px;
    }
    #projectList::-webkit-scrollbar-track {
        background: transparent;
    }
    #projectList::-webkit-scrollbar-thumb {
        background: #e2e8f0;
        border-radius: 10px;
    }
    #projectList::-webkit-scrollbar-thumb:hover {
        background: #cbd5e1;
    }
</style>
@endsection
