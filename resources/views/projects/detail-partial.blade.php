<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Informasi Utama -->
    <div class="bg-gray-50 p-4 rounded-lg">
        <h4 class="font-semibold text-gray-900 mb-3 border-b pb-2">Informasi Utama</h4>
        <div class="space-y-2 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500">IDPA:</span>
                <span class="font-medium">{{ $project->project_number }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Customer Name:</span>
                <span class="font-medium">{{ $project->customer_name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Nama Produk:</span>
                <span class="font-medium">{{ $project->product_name ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Alamat:</span>
                <span class="font-medium text-right max-w-[200px]">{{ $project->address ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Jenis Mutasi:</span>
                <span class="font-medium">{{ $project->mutation_type ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Service ID:</span>
                <span class="font-medium">{{ $project->service_id ?? '-' }}</span>
            </div>
        </div>
    </div>

    <!-- Tanggal & Target -->
    <div class="bg-gray-50 p-4 rounded-lg">
        <h4 class="font-semibold text-gray-900 mb-3 border-b pb-2">Tanggal & Target</h4>
        <div class="space-y-2 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500">Created Date:</span>
                <span class="font-medium">{{ $project->created_date ? $project->created_date->format('d/m/Y') : '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Created On:</span>
                <span class="font-medium">{{ $project->created_on ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Target Aktivasi:</span>
                <span class="font-medium">{{ $project->target_activation ? $project->target_activation->format('d/m/Y') : '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Target RFS:</span>
                <span class="font-medium">{{ $project->target_rfs ? $project->target_rfs->format('d/m/Y') : '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">BAI Date:</span>
                <span class="font-medium">{{ $project->bai_date ? $project->bai_date->format('d/m/Y') : '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">BAA Date:</span>
                <span class="font-medium">{{ $project->baa_date ? $project->baa_date->format('d/m/Y') : '-' }}</span>
            </div>
        </div>
    </div>

    <!-- Status -->
    <div class="bg-gray-50 p-4 rounded-lg">
        <h4 class="font-semibold text-gray-900 mb-3 border-b pb-2">Status</h4>
        <div class="space-y-2 text-sm">
            <div class="flex justify-between items-center">
                <span class="text-gray-500">Status Proyek:</span>
                @if($project->status === 'Selesai')
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Selesai</span>
                @elseif($project->status === 'Terkendala')
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Terkendala</span>
                @else
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">On Progress</span>
                @endif
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Status PA:</span>
                <span class="font-medium">{{ $project->pa_status ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Status Instalasi:</span>
                <span class="font-medium">{{ $project->installation_status ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Mutation Status:</span>
                <span class="font-medium">{{ $project->mutation_status ?? '-' }}</span>
            </div>
        </div>
    </div>

    <!-- PTL & Koordinasi -->
    <div class="bg-gray-50 p-4 rounded-lg">
        <h4 class="font-semibold text-gray-900 mb-3 border-b pb-2">PTL & Koordinasi</h4>
        <div class="space-y-2 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500">Nama PTL:</span>
                <span class="font-medium">{{ $project->ptl_name ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Disposisi PTL:</span>
                <span class="font-medium">{{ $project->ptl_disposition ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Konfirmasi PTL:</span>
                <span class="font-medium">{{ $project->ptl_confirmation ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">Kendala PA:</span>
                <span class="font-medium text-red-600">{{ $project->pa_constraint ?? '-' }}</span>
            </div>
        </div>
    </div>

    <!-- Aging -->
    <div class="bg-gray-50 p-4 rounded-lg">
        <h4 class="font-semibold text-gray-900 mb-3 border-b pb-2">Aging</h4>
        <div class="space-y-2 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500">Aging Days:</span>
                <span class="font-medium">{{ $project->aging ?? 0 }} hari</span>
            </div>
            <div class="flex justify-between items-center">
                <span class="text-gray-500">Aging Level:</span>
                @if($project->aging_level === 'On Track')
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">On Track</span>
                @elseif($project->aging_level === 'Warning')
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Warning</span>
                @elseif($project->aging_level === 'Critical')
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800">Critical</span>
                @elseif($project->aging_level === 'Overdue')
                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Overdue</span>
                @else
                <span class="text-gray-400">-</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Owner & Node -->
    <div class="bg-gray-50 p-4 rounded-lg">
        <h4 class="font-semibold text-gray-900 mb-3 border-b pb-2">Owner & Node</h4>
        <div class="space-y-2 text-sm">
            <div class="flex justify-between">
                <span class="text-gray-500">SBU Owner:</span>
                <span class="font-medium">{{ $project->sbu_owner ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">KP Owner:</span>
                <span class="font-medium">{{ $project->kp_owner ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">SBU Node:</span>
                <span class="font-medium">{{ $project->sbunode ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500">KP Node:</span>
                <span class="font-medium">{{ $project->kpnode ?? '-' }}</span>
            </div>
        </div>
    </div>
</div>

<!-- Rincian Pekerjaan ( dari JSON details ) -->
@if(!empty($details))
<div class="mt-6">
    <h4 class="font-semibold text-gray-900 mb-3 border-b pb-2">Rincian Pekerjaan</h4>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($details as $key => $value)
        @if($value)
        <div class="bg-gray-50 p-3 rounded-lg">
            <span class="text-xs text-gray-500 uppercase">{{ ucwords(str_replace(['_', ' '], ' ', $key)) }}</span>
            <p class="font-medium text-sm mt-1">{{ is_array($value) ? json_encode($value) : $value }}</p>
        </div>
        @endif
        @endforeach
    </div>
</div>
@endif

<!-- Actions -->
<div class="mt-6 flex justify-end gap-2 pt-4 border-t">
    <a href="{{ route('projects.show', $project) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
        Lihat Halaman Detail
    </a>
    <button onclick="closeDetailModal()" class="px-4 py-2 bg-gray-300 rounded-md hover:bg-gray-400">
        Tutup
    </button>
</div>
