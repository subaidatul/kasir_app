<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Pendapatan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('pendapatan.update', $pendapatan->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Bagian Pemilihan Jenis Pendapatan -->
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Pilih Jenis Pendapatan:</label>
                            <div class="flex space-x-2">
                                <button type="button" data-jenis="Caffe / Wifi / Parkir" class="jenis-button bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                    Caffe / Wifi / Parkir
                                </button>
                                <button type="button" data-jenis="Seluncuran" class="jenis-button bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                    Seluncuran
                                </button>
                                <button type="button" data-jenis="ATV" class="jenis-button bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                    ATV
                                </button>
                                <button type="button" data-jenis="Sewa Tempat" class="jenis-button bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                    Sewa Tempat
                                </button>
                            </div>
                            <input type="hidden" name="jenis_pendapatan" id="jenis_pendapatan_input" value="{{ old('jenis_pendapatan', $pendapatan->jenis_pendapatan) }}" required>
                        </div>
                        
                        <!-- Form Umum -->
                        <div id="form-umum">
                            <div class="mb-4">
                                <label for="unit_usaha_id" class="block text-gray-700 text-sm font-bold mb-2">Unit Usaha:</label>
                                <select name="unit_usaha_id" id="unit_usaha_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                    <option value="" disabled>Pilih Unit Usaha</option>
                                    @foreach ($unitUsahas as $unit)
                                        <option value="{{ $unit->id }}" {{ old('unit_usaha_id', $pendapatan->unit_usaha_id) == $unit->id ? 'selected' : '' }}>{{ $unit->nama }}</option>
                                    @endforeach
                                </select>
                                @error('unit_usaha_id')
                                    <p class="text-red-500 text-xs italic">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label for="tanggal" class="block text-gray-700 text-sm font-bold mb-2">Tanggal:</label>
                                <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', \Carbon\Carbon::parse($pendapatan->tanggal)->format('Y-m-d')) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                @error('tanggal')
                                    <p class="text-red-500 text-xs italic">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label for="deskripsi" class="block text-gray-700 text-sm font-bold mb-2">Deskripsi:</label>
                                <textarea name="deskripsi" id="deskripsi" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>{{ old('deskripsi', $pendapatan->deskripsi) }}</textarea>
                                @error('deskripsi')
                                    <p class="text-red-500 text-xs italic">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Form Khusus -->
                        @php
                            $detail = json_decode($pendapatan->detail, true);
                        @endphp

                        <div id="form-caffe" class="form-content hidden">
                            <div class="mb-4">
                                <label for="item" class="block text-gray-700 text-sm font-bold mb-2">Item:</label>
                                <input type="text" name="item" id="item" value="{{ old('item', $detail['item'] ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="mb-4">
                                    <label for="jumlah_item" class="block text-gray-700 text-sm font-bold mb-2">Jumlah Item:</label>
                                    <input type="number" name="jumlah_item" id="jumlah_item" value="{{ old('jumlah_item', $detail['jumlah_item'] ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                </div>
                                <div class="mb-4">
                                    <label for="harga_satuan" class="block text-gray-700 text-sm font-bold mb-2">Harga Satuan:</label>
                                    <input type="number" name="harga_satuan" id="harga_satuan" value="{{ old('harga_satuan', $detail['harga_satuan'] ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                </div>
                            </div>
                        </div>

                        <div id="form-seluncuran" class="form-content hidden">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="mb-4">
                                    <label for="tiket_terjual" class="block text-gray-700 text-sm font-bold mb-2">Tiket Terjual:</label>
                                    <input type="number" name="tiket_terjual" id="tiket_terjual" value="{{ old('tiket_terjual', $detail['tiket_terjual'] ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                </div>
                                <div class="mb-4">
                                    <label for="harga_tiket" class="block text-gray-700 text-sm font-bold mb-2">Harga Tiket:</label>
                                    <input type="number" name="harga_tiket" id="harga_tiket" value="{{ old('harga_tiket', $detail['harga_tiket'] ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                </div>
                            </div>
                        </div>

                        <div id="form-atv" class="form-content hidden">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="mb-4">
                                    <label for="jumlah_sewa" class="block text-gray-700 text-sm font-bold mb-2">Jumlah Sewa:</label>
                                    <input type="number" name="jumlah_sewa" id="jumlah_sewa" value="{{ old('jumlah_sewa', $detail['jumlah_sewa'] ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                </div>
                                <div class="mb-4">
                                    <label for="durasi_sewa" class="block text-gray-700 text-sm font-bold mb-2">Durasi Sewa:</label>
                                    <input type="text" name="durasi_sewa" id="durasi_sewa" value="{{ old('durasi_sewa', $detail['durasi_sewa'] ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="tarif_sewa" class="block text-gray-700 text-sm font-bold mb-2">Tarif Sewa:</label>
                                <input type="number" name="tarif_sewa" id="tarif_sewa" value="{{ old('tarif_sewa', $detail['tarif_sewa'] ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            </div>
                        </div>

                        <div id="form-sewa-tempat" class="form-content hidden">
                            <div class="mb-4">
                                <label for="nama_penyewa" class="block text-gray-700 text-sm font-bold mb-2">Nama Penyewa:</label>
                                <input type="text" name="nama_penyewa" id="nama_penyewa" value="{{ old('nama_penyewa', $detail['nama_penyewa'] ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            </div>
                            <div class="grid grid-cols-3 gap-4">
                                <div class="mb-4">
                                    <label for="harga_awal" class="block text-gray-700 text-sm font-bold mb-2">Harga Awal:</label>
                                    <input type="number" name="harga_awal" id="harga_awal" value="{{ old('harga_awal', $detail['harga_awal'] ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                </div>
                                <div class="mb-4">
                                    <label for="diskon" class="block text-gray-700 text-sm font-bold mb-2">Diskon (%):</label>
                                    <input type="number" name="diskon" id="diskon" value="{{ old('diskon', $detail['diskon'] ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                </div>
                                <div class="mb-4">
                                    <label for="harga_akhir" class="block text-gray-700 text-sm font-bold mb-2">Harga Akhir:</label>
                                    <input type="number" name="harga_akhir" id="harga_akhir" value="{{ old('harga_akhir', $detail['harga_akhir'] ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between mt-6">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Script JavaScript untuk logika form dinamis -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const jenisButtons = document.querySelectorAll('.jenis-button');
            const jenisInput = document.getElementById('jenis_pendapatan_input');
            const formUmum = document.getElementById('form-umum');
            const formContents = document.querySelectorAll('.form-content');
            
            // Inisialisasi form dengan data yang sudah ada
            const initialJenis = jenisInput.value;
            if (initialJenis) {
                formUmum.classList.remove('hidden');

                formContents.forEach(form => form.classList.add('hidden'));

                const activeButton = document.querySelector(`.jenis-button[data-jenis="${initialJenis}"]`);
                if (activeButton) {
                    activeButton.classList.remove('bg-gray-200', 'text-gray-800');
                    activeButton.classList.add('bg-blue-500', 'text-white');
                }

                const activeFormId = initialJenis === 'Caffe / Wifi / Parkir' ? 'form-caffe' :
                                     initialJenis === 'Seluncuran' ? 'form-seluncuran' :
                                     initialJenis === 'ATV' ? 'form-atv' :
                                     initialJenis === 'Sewa Tempat' ? 'form-sewa-tempat' : null;

                if (activeFormId) {
                    const activeForm = document.getElementById(activeFormId);
                    if (activeForm) {
                        activeForm.classList.remove('hidden');
                    }
                }
            } else {
                formUmum.classList.add('hidden');
            }

            jenisButtons.forEach(button => {
                button.addEventListener('click', function() {
                    jenisButtons.forEach(btn => {
                        btn.classList.remove('bg-blue-500', 'text-white');
                        btn.classList.add('bg-gray-200', 'text-gray-800');
                    });
                    
                    this.classList.remove('bg-gray-200', 'text-gray-800');
                    this.classList.add('bg-blue-500', 'text-white');

                    formContents.forEach(form => form.classList.add('hidden'));

                    formUmum.classList.remove('hidden');
                    const jenis = this.getAttribute('data-jenis');
                    jenisInput.value = jenis;

                    const activeFormId = jenis === 'Caffe / Wifi / Parkir' ? 'form-caffe' :
                                         jenis === 'Seluncuran' ? 'form-seluncuran' :
                                         jenis === 'ATV' ? 'form-atv' :
                                         jenis === 'Sewa Tempat' ? 'form-sewa-tempat' : null;

                    if (activeFormId) {
                        document.getElementById(activeFormId).classList.remove('hidden');
                    }
                });
            });

            // Logika untuk perhitungan real-time
            const inputsToCalculate = [
                document.getElementById('jumlah_item'),
                document.getElementById('harga_satuan'),
                document.getElementById('tiket_terjual'),
                document.getElementById('harga_tiket'),
                document.getElementById('jumlah_sewa'),
                document.getElementById('tarif_sewa'),
                document.getElementById('harga_awal'),
                document.getElementById('diskon')
            ];

            function calculateAndSetTotal() {
                const jenis = jenisInput.value;
                if (jenis === 'Sewa Tempat') {
                    const hargaAwal = parseFloat(document.getElementById('harga_awal').value) || 0;
                    const diskon = parseFloat(document.getElementById('diskon').value) || 0;
                    const hargaAkhir = hargaAwal - (hargaAwal * (diskon / 100));
                    document.getElementById('harga_akhir').value = hargaAkhir;
                }
            }

            inputsToCalculate.forEach(input => {
                if (input) {
                    input.addEventListener('input', calculateAndSetTotal);
                }
            });

            // Panggil fungsi perhitungan saat halaman dimuat untuk data yang sudah ada
            calculateAndSetTotal();
        });
    </script>
</x-app-layout>