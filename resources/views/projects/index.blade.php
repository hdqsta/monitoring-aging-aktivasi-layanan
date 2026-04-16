@extends('layouts.app')

@section('title', 'Manajemen Proyek')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-6 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-900">Manajemen Proyek</h1>
            <div class="flex gap-2">
                <a href="{{ route('import.index') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md">
                    Import Data
                </a>
                <button onclick="document.getElementById('createModal').classList.remove('hidden')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
                    + Tambah Proyek
                </button>
            </div>
        </div>

        <!-- Bulk Actions (Admin only) -->
        @if(auth()->user()->role === 'Admin')
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 p-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <label class="flex items-center">
                        <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-blue-600 mr-2">
                        <span class="text-sm text-gray-700">Pilih Semua di Halaman Ini</span>
                    </label>
                    <span class="text-sm text-gray-500" id="selectedCount">0 dipilih</span>
                </div>
                <div class="flex gap-2">
                    <button onclick="deleteSelected()" id="deleteSelectedBtn" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md text-sm disabled:opacity-50 disabled:cursor-not-allowed" disabled>
                        Hapus Terpilih
                    </button>
                    <button onclick="deleteAll()" class="bg-red-800 hover:bg-red-900 text-white px-4 py-2 rounded-md text-sm">
                        Hapus Semua Data
                    </button>
                </div>
            </div>
        </div>
        @endif

        <!-- Filters -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 p-4">
            <form method="GET" class="flex flex-wrap gap-4 items-end">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-xs font-medium text-gray-500 mb-1">Pencarian</label>
                    <input type="text" name="search" placeholder="Cari IDPA, customer, produk, PTL..." value="{{ request('search') }}" class="w-full rounded-md border-gray-300 shadow-sm text-sm">
                </div>
                <div class="w-40">
                    <label class="block text-xs font-medium text-gray-500 mb-1">Wilayah (PIC Sub Bidang)</label>
                    <select name="wilayah" class="w-full rounded-md border-gray-300 shadow-sm text-sm">
                        <option value="">Semua Wilayah</option>
                        @foreach($picSubBidangs as $pic)
                        <option value="{{ $pic }}" {{ request('wilayah') == $pic ? 'selected' : '' }}>{{ $pic }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="w-40">
                    <label class="block text-xs font-medium text-gray-500 mb-1">Status</label>
                    <select name="status" class="w-full rounded-md border-gray-300 shadow-sm text-sm">
                        <option value="">Semua Status</option>
                        <option value="On Progress" {{ request('status') == 'On Progress' ? 'selected' : '' }}>On Progress</option>
                        <option value="Terkendala" {{ request('status') == 'Terkendala' ? 'selected' : '' }}>Terkendala</option>
                        <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
                <div class="w-40">
                    <label class="block text-xs font-medium text-gray-500 mb-1">Aging</label>
                    <select name="aging_level" class="w-full rounded-md border-gray-300 shadow-sm text-sm">
                        <option value="">Semua Aging</option>
                        <option value="On Track" {{ request('aging_level') == 'On Track' ? 'selected' : '' }}>On Track</option>
                        <option value="Warning" {{ request('aging_level') == 'Warning' ? 'selected' : '' }}>Warning</option>
                        <option value="Critical" {{ request('aging_level') == 'Critical' ? 'selected' : '' }}>Critical</option>
                        <option value="Overdue" {{ request('aging_level') == 'Overdue' ? 'selected' : '' }}>Overdue</option>
                    </select>
                </div>
                <div class="w-40">
                    <label class="block text-xs font-medium text-gray-500 mb-1">Status PA</label>
                    <select name="pa_status" class="w-full rounded-md border-gray-300 shadow-sm text-sm">
                        <option value="">Semua Status PA</option>
                        <option value="Draft" {{ request('pa_status') == 'Draft' ? 'selected' : '' }}>Draft</option>
                        <option value="Submitted" {{ request('pa_status') == 'Submitted' ? 'selected' : '' }}>Submitted</option>
                        <option value="Approved" {{ request('pa_status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                        <option value="Rejected" {{ request('pa_status') == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-md text-sm">Filter</button>
                    @if(request()->has('search') || request()->has('wilayah') || request()->has('status') || request()->has('aging_level') || request()->has('pa_status'))
                    <a href="{{ route('projects.index') }}" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-md text-sm">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Table with horizontal scroll -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            @if(auth()->user()->role === 'Admin')
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">
                                <input type="checkbox" id="selectAllTop" class="rounded border-gray-300 text-blue-600">
                            </th>
                            @endif
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">IDPA</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Nama Produk</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Customer</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Alamat</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Jenis Mutasi</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Target Aktivasi</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Target RFS</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Status PA</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Status Instalasi</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">PTL</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Disposisi PTL</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Kendala PA</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Aging</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase whitespace-nowrap">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($projects as $project)
                        <tr class="hover:bg-gray-50 cursor-pointer" onclick="openDetailModal({{ $project->id }})">
                            @if(auth()->user()->role === 'Admin')
                            <td class="px-4 py-3 whitespace-nowrap" onclick="event.stopPropagation()">
                                <input type="checkbox" class="project-checkbox rounded border-gray-300 text-blue-600" value="{{ $project->id }}">
                            </td>
                            @endif
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-blue-600">{{ $project->project_number }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $project->product_name ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $project->customer_name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-500 max-w-[200px] truncate">{{ $project->address ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $project->mutation_type ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                @if($project->target_activation)
                                    {{ $project->target_activation->format('d/m/Y') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                @if($project->target_rfs)
                                    {{ $project->target_rfs->format('d/m/Y') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($project->pa_status)
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">{{ $project->pa_status }}</span>
                                @else
                                <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $project->installation_status ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $project->ptl_name ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $project->ptl_disposition ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $project->pa_constraint ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($project->aging_level === 'On Track')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">{{ $project->aging ?? 0 }} hari</span>
                                @elseif($project->aging_level === 'Warning')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">{{ $project->aging ?? 0 }} hari</span>
                                @elseif($project->aging_level === 'Critical')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800">{{ $project->aging ?? 0 }} hari</span>
                                @elseif($project->aging_level === 'Overdue')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">{{ $project->aging ?? 0 }} hari</span>
                                @else
                                <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($project->status === 'Selesai')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Selesai</span>
                                @elseif($project->status === 'Terkendala')
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Terkendala</span>
                                @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">On Progress</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'Admin' ? '15' : '14' }}" class="px-6 py-4 text-center text-gray-500">Belum ada proyek</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $projects->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Detail Modal -->
<div id="detailModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-10 mx-auto p-5 border w-full max-w-4xl shadow-lg rounded-md bg-white max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold">Detail Proyek</h3>
            <button onclick="closeDetailModal()" class="text-gray-500 hover:text-gray-700">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div id="detailModalContent" class="space-y-4">
            <!-- Content will be loaded via AJAX -->
            <div class="flex justify-center">
                <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-blue-600"></div>
            </div>
        </div>
    </div>
</div>

<script>
// Select All functionality
document.getElementById('selectAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.project-checkbox');
    checkboxes.forEach(cb => cb.checked = this.checked);
    updateSelectedCount();
});

document.getElementById('selectAllTop').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.project-checkbox');
    checkboxes.forEach(cb => cb.checked = this.checked);
    document.getElementById('selectAll').checked = this.checked;
    updateSelectedCount();
});

// Update selected count and button state
function updateSelectedCount() {
    const checkboxes = document.querySelectorAll('.project-checkbox:checked');
    const count = checkboxes.length;
    document.getElementById('selectedCount').textContent = count + ' dipilih';
    document.getElementById('deleteSelectedBtn').disabled = count === 0;
}

// Add event listener to all checkboxes
document.querySelectorAll('.project-checkbox').forEach(cb => {
    cb.addEventListener('change', function() {
        updateSelectedCount();
        // Update select all checkbox state
        const allCheckboxes = document.querySelectorAll('.project-checkbox');
        const checkedCheckboxes = document.querySelectorAll('.project-checkbox:checked');
        document.getElementById('selectAll').checked = allCheckboxes.length === checkedCheckboxes.length;
        document.getElementById('selectAllTop').checked = allCheckboxes.length === checkedCheckboxes.length;
    });
});

// Delete selected projects
function deleteSelected() {
    const checkboxes = document.querySelectorAll('.project-checkbox:checked');
    const ids = Array.from(checkboxes).map(cb => cb.value);

    if (ids.length === 0) {
        alert('Pilih setidaknya satu proyek untuk dihapus');
        return;
    }

    if (!confirm('Apakah Anda yakin ingin menghapus ' + ids.length + ' proyek? Data yang dihapus tidak dapat dikembalikan.')) {
        return;
    }

    fetch('{{ route('projects.bulk-delete') }}', {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ ids: ids })
    })
    .then(response => {
        if (response.status === 403) {
            alert('Anda tidak memiliki akses untuk menghapus proyek. Hanya Admin yang dapat menghapus.');
            return Promise.reject('Unauthorized');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('Gagal menghapus proyek: ' + data.message);
        }
    })
    .catch(error => {
        if (error !== 'Unauthorized') {
            alert('Terjadi kesalahan: ' + error);
        }
    });
}

// Delete all projects (based on current filters)
function deleteAll() {
    const currentFilters = new URLSearchParams(window.location.search);

    if (!confirm('Apakah Anda yakin ingin menghapus SEMUA proyek sesuai filter saat ini? Data yang dihapus tidak dapat dikembalikan.')) {
        return;
    }

    fetch('{{ route('projects.delete-all') }}?' + currentFilters.toString(), {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => {
        if (response.status === 403) {
            alert('Anda tidak memiliki akses untuk menghapus proyek. Hanya Admin yang dapat menghapus.');
            return Promise.reject('Unauthorized');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('Gagal menghapus proyek: ' + data.message);
        }
    })
    .catch(error => {
        if (error !== 'Unauthorized') {
            alert('Terjadi kesalahan: ' + error);
        }
    });
}

function openDetailModal(projectId) {
    document.getElementById('detailModal').classList.remove('hidden');
    document.getElementById('detailModalContent').innerHTML = '<div class="flex justify-center"><div class="animate-spin rounded-full h-10 w-10 border-b-2 border-blue-600"></div></div>';

    // Fetch project details
    fetch('/projects/' + projectId + '/detail')
        .then(response => response.text())
        .then(html => {
            document.getElementById('detailModalContent').innerHTML = html;
        })
        .catch(error => {
            document.getElementById('detailModalContent').innerHTML = '<p class="text-red-500">Gagal memuat detail proyek</p>';
        });
}

function closeDetailModal() {
    document.getElementById('detailModal').classList.add('hidden');
}

// Close modal when clicking outside
document.getElementById('detailModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDetailModal();
    }
});
</script>
@endsection
