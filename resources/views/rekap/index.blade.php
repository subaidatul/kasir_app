<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Rekap Laporan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Filter Laporan</h3>
                    
                    <form action="{{ route('rekap.index') }}" method="GET" class="mb-6">
                        <div class="flex items-center space-x-4">
                            <div>
                                <label for="unit_usaha_id" class="block text-sm font-medium text-gray-700">Unit Usaha</label>
                                <select name="unit_usaha_id" id="unit_usaha_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    <option value="">Semua Unit Usaha</option>
                                    @foreach($unitUsahas as $unitUsaha)
                                        <option value="{{ $unitUsaha->id }}" {{ $selectedUnitUsahaId == $unitUsaha->id ? 'selected' : '' }}>
                                            {{ $unitUsaha->nama_unit }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="filter_type" class="block text-sm font-medium text-gray-700">Filter Berdasarkan</label>
                                <select name="filter" id="filter_type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    <option value="tanggal" {{ $filterType == 'tanggal' ? 'selected' : '' }}>Tanggal</option>
                                    <option value="bulan" {{ $filterType == 'bulan' ? 'selected' : '' }}>Bulan</option>
                                    <option value="tahun" {{ $filterType == 'tahun' ? 'selected' : '' }}>Tahun</option>
                                </select>
                            </div>

                            <div id="filter-value-container">
                                <label for="filter_value" class="block text-sm font-medium text-gray-700">Nilai</label>
                                <input type="date" name="value" id="filter_value" value="{{ $filterValue }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            </div>
                            
                            <div class="mt-5">
                                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Filter
                                </button>
                            </div>
                        </div>
                    </form>

                    <h3 class="text-xl font-bold mt-8 mb-4">Hasil Laporan</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-center">
                        <div class="bg-gray-100 p-6 rounded-lg shadow">
                            <p class="text-gray-500">Total Pendapatan</p>
                            <p class="text-2xl font-bold text-green-600 mt-2">
                                Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="bg-gray-100 p-6 rounded-lg shadow">
                            <p class="text-gray-500">Total Pengeluaran</p>
                            <p class="text-2xl font-bold text-red-600 mt-2">
                                Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="bg-gray-100 p-6 rounded-lg shadow">
                            <p class="text-gray-500">Laba Kotor</p>
                            <p class="text-2xl font-bold text-gray-800 mt-2">
                                Rp {{ number_format($labaKotor, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="bg-gray-100 p-6 rounded-lg shadow">
                            <p class="text-gray-500">Laba Bersih</p>
                            <p class="text-2xl font-bold text-purple-600 mt-2">
                                Rp {{ number_format($labaBersih, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const filterTypeSelect = document.getElementById('filter_type');
            const filterValueInput = document.getElementById('filter_value');

            function updateFilterInputType() {
                const type = filterTypeSelect.value;
                if (type === 'tanggal') {
                    filterValueInput.type = 'date';
                } else if (type === 'bulan') {
                    filterValueInput.type = 'month';
                } else if (type === 'tahun') {
                    filterValueInput.type = 'number';
                }
            }

            filterTypeSelect.addEventListener('change', updateFilterInputType);
            updateFilterInputType();
        });
    </script>
</x-app-layout>