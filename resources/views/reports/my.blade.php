<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="GET" action="{{ route('executive.export-pdf') }}" class="mb-6">
                        <div class="grid grid-cols-4 gap-4">
                            <div>
                                <label class="block text-sm font-medium">Start Date</label>
                                <input type="date" name="start_date" class="mt-1 block w-full rounded border-gray-300">
                            </div>
                            <div>
                                <label class="block text-sm font-medium">End Date</label>
                                <input type="date" name="end_date" class="mt-1 block w-full rounded border-gray-300">
                            </div>
                            <div>
                                <label class="block text-sm font-medium">Wilayah</label>
                                <select name="region_id" class="mt-1 block w-full rounded border-gray-300">
                                    <option value="">Semua Wilayah</option>
                                    @foreach($regions ?? [] as $region)
                                        <option value="{{ $region->id }}">{{ $region->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex items-end">
                                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                                    Generate Laporan
                                </button>
                            </div>
                        </div>
                    </form>

                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Format</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($reports as $report)
                            <tr>
                                <td class="px-6 py-4">{{ $report->created_at->format('d F Y H:i') }}</td>
                                <td class="px-6 py-4 uppercase">{{ $report->format ?? '...' }}</td>
                                <td class="px-6 py-4">
                                    @switch($report->status)
                                        @case('pending') <span class="text-yellow-600">Menunggu</span> @break
                                        @case('processing') <span class="text-blue-600">Diproses</span> @break
                                        @case('completed') <span class="text-green-600">Selesai</span> @break
                                        @case('failed') <span class="text-red-600">Gagal: {{ $report->error_message }}</span> @break
                                    @endswitch
                                </td>
                                <td class="px-6 py-4">
                                    @if($report->status === 'completed')
                                        <a href="{{ route('executive.reports.download', $report) }}" class="text-blue-600 hover:underline">Download</a>
                                    @else
                                        <button onclick="location.reload()" class="text-gray-400">Refresh</button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-4 text-center text-gray-500">Belum ada laporan</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>