@extends('layouts.app')

@section('title', 'Manajemen Wilayah')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Manajemen Wilayah</h1>
            <p class="text-sm text-gray-600 mt-1">Wilayah diambil dari data PIC Sub Bidang pada proyek</p>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">PIC Sub Bidang</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah Proyek</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($picSubBidangs as $picSubBidang)
                    @php
                        $projectCount = \App\Models\Project::whereJsonContains('details->pic_sub_bidang', $picSubBidang)->count();
                    @endphp
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $picSubBidang }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $projectCount }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <button onclick="openDeleteModal('{{ base64_encode($picSubBidang) }}', {{ $projectCount }})" class="text-red-600 hover:text-red-900">Hapus Proyek</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-6 py-4 text-center text-gray-500">Belum ada wilayah (PIC Sub Bidang)</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div id="deleteModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <h3 class="text-lg font-semibold mb-4">Hapus Proyek</h3>
        <p class="text-sm text-gray-600 mb-4">Wilayah ini memiliki <span id="projectCount">0</span> proyek. Pilih proyek yang ingin dihapus:</p>
        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')
            <div id="projectList" class="mb-4 max-h-60 overflow-y-auto border rounded p-2">
                <!-- Checkboxes will be loaded here -->
            </div>
            <div class="flex justify-between items-center">
                <label class="flex items-center text-sm">
                    <input type="checkbox" id="selectAll" class="mr-2"> Pilih Semua
                </label>
                <div class="flex gap-2">
                    <button type="button" onclick="document.getElementById('deleteModal').classList.add('hidden')" class="px-4 py-2 bg-gray-300 rounded-md">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md">Hapus</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function openDeleteModal(encodedName, count) {
    document.getElementById('deleteModal').classList.remove('hidden');
    document.getElementById('projectCount').textContent = count;
    document.getElementById('deleteForm').action = '/regions/' + encodedName;

    // Load projects for this pic_sub_bidang
    fetch('/regions/' + encodedName + '/projects')
        .then(response => response.json())
        .then(projects => {
            const projectList = document.getElementById('projectList');
            if (projects.length === 0) {
                projectList.innerHTML = '<p class="text-sm text-gray-500">Tidak ada proyek</p>';
            } else {
                projectList.innerHTML = projects.map(p => `
                    <label class="flex items-center py-1">
                        <input type="checkbox" name="project_ids[]" value="${p.id}" class="mr-2 project-checkbox">
                        <span class="text-sm">${p.project_number} - ${p.customer_name}</span>
                    </label>
                `).join('');
            }
        });
}

document.getElementById('selectAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.project-checkbox');
    checkboxes.forEach(cb => cb.checked = this.checked);
});
</script>
@endsection
