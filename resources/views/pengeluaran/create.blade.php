<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Input Pengeluaran') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form action="{{ route('pengeluaran.store') }}" method="POST">
                        @csrf
                        <div class="space-y-6">
                            <div>
                                <label for="unit_usaha_id" class="block font-medium text-sm text-gray-700">Unit Usaha</label>
                                <select name="unit_usaha_id" id="unit_usaha_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                    <option value="">Pilih Unit Usaha</option>
                                    @foreach($unitUsahas as $unitUsaha)
                                        <option value="{{ $unitUsaha->id }}">{{ $unitUsaha->nama_unit }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="tanggal" class="block font-medium text-sm text-gray-700">Tanggal</label>
                                <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            </div>

                            <div>
                                <label for="keperluan" class="block font-medium text-sm text-gray-700">Keperluan</label>
                                <input type="text" name="keperluan" id="keperluan" value="{{ old('keperluan') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="jumlah_item" class="block font-medium text-sm text-gray-700">Jumlah Item</label>
                                    <input type="number" name="jumlah_item" id="jumlah_item" value="{{ old('jumlah_item', 0) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                </div>
                                <div>
                                    <label for="harga_satuan" class="block font-medium text-sm text-gray-700">Harga Satuan</label>
                                    <div class="mt-1 relative rounded-md shadow-sm">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 sm:text-sm">Rp</span>
                                        </div>
                                        <input type="number" name="harga_satuan" id="harga_satuan" value="{{ old('harga_satuan', 0) }}" class="block w-full pl-9 pr-12 sm:text-sm border-gray-300 rounded-md" required>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label for="total_display" class="block font-medium text-sm text-gray-700">Total</label>
                                <div class="mt-1 relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 sm:text-sm">Rp</span>
                                    </div>
                                    <input type="text" id="total_display" class="block w-full pl-9 pr-12 sm:text-sm border-gray-300 rounded-md bg-gray-100" readonly>
                                    <input type="hidden" name="total" id="total_input">
                                </div>
                            </div>
                        </div>

                        <div class="mt-6">
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const jumlahItem = document.getElementById('jumlah_item');
            const hargaSatuan = document.getElementById('harga_satuan');
            const totalDisplay = document.getElementById('total_display');
            const totalInput = document.getElementById('total_input');

            function calculateTotal() {
                const jumlah = parseFloat(jumlahItem.value) || 0;
                const harga = parseFloat(hargaSatuan.value) || 0;
                const total = jumlah * harga;
                
                totalDisplay.value = new Intl.NumberFormat('id-ID').format(total);
                totalInput.value = total;
            }

            jumlahItem.addEventListener('input', calculateTotal);
            hargaSatuan.addEventListener('input', calculateTotal);

            calculateTotal();
        });
    </script>
</x-app-layout>