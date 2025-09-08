<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Data Pendapatan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('pendapatan.store') }}" method="POST">
                        @csrf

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
                            <input type="hidden" name="jenis_pendapatan" id="jenis_pendapatan_input" required>
                        </div>
                        
                        <div id="form-umum" class="hidden">
                            <div class="mb-4">
                                <label for="unit_usaha_id" class="block text-gray-700 text-sm font-bold mb-2">Unit Usaha:</label>
                                <select name="unit_usaha_id" id="unit_usaha_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                    <option value="" disabled selected>Pilih Unit Usaha</option>
                                    @foreach ($unitUsahas as $unit)
                                        <option value="{{ $unit->id }}">{{ $unit->nama_unit }}</option>
                                    @endforeach
                                </select>
                                @error('unit_usaha_id')
                                    <p class="text-red-500 text-xs italic">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label for="tanggal" class="block text-gray-700 text-sm font-bold mb-2">Tanggal:</label>
                                <input type="date" name="tanggal" id="tanggal" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                @error('tanggal')
                                    <p class="text-red-500 text-xs italic">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label for="deskripsi" class="block text-gray-700 text-sm font-bold mb-2">Deskripsi:</label>
                                <input type="text" name="deskripsi" id="deskripsi" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                @error('deskripsi')
                                    <p class="text-red-500 text-xs italic">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div id="form-caffe" class="form-content hidden">
                            <div class="mb-4">
                                <label for="item" class="block text-gray-700 text-sm font-bold mb-2">Item:</label>
                                <input type="text" name="item" id="item" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="mb-4">
                                    <label for="jumlah_item" class="block text-gray-700 text-sm font-bold mb-2">Jumlah Item:</label>
                                    <input type="number" name="jumlah_item" id="jumlah_item" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                </div>
                                <div class="mb-4">
                                    <label for="harga_satuan" class="block text-gray-700 text-sm font-bold mb-2">Harga Satuan:</label>
                                    <input type="number" name="harga_satuan" id="harga_satuan" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                </div>
                            </div>
                        </div>

                        <div id="form-seluncuran" class="form-content hidden">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="mb-4">
                                    <label for="tiket_terjual" class="block text-gray-700 text-sm font-bold mb-2">Tiket Terjual:</label>
                                    <input type="number" name="tiket_terjual" id="tiket_terjual" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                </div>
                                <div class="mb-4">
                                    <label for="harga_tiket" class="block text-gray-700 text-sm font-bold mb-2">Harga Tiket:</label>
                                    <input type="number" name="harga_tiket" id="harga_tiket" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                </div>
                            </div>
                        </div>

                        <div id="form-atv" class="form-content hidden">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="mb-4">
                                    <label for="jumlah_sewa" class="block text-gray-700 text-sm font-bold mb-2">Jumlah Sewa:</label>
                                    <input type="number" name="jumlah_sewa" id="jumlah_sewa" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                </div>
                                <div class="mb-4">
                                    <label for="durasi_sewa" class="block text-gray-700 text-sm font-bold mb-2">Durasi Sewa:</label>
                                    <input type="text" name="durasi_sewa" id="durasi_sewa" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="tarif_sewa" class="block text-gray-700 text-sm font-bold mb-2">Tarif Sewa:</label>
                                <input type="number" name="tarif_sewa" id="tarif_sewa" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            </div>
                        </div>

                        <div id="form-sewa-tempat" class="form-content hidden">
                            <div class="mb-4">
                                <label for="nama_penyewa" class="block text-gray-700 text-sm font-bold mb-2">Nama Penyewa:</label>
                                <input type="text" name="nama_penyewa" id="nama_penyewa" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                            </div>
                            <div class="grid grid-cols-3 gap-4">
                                <div class="mb-4">
                                    <label for="harga_awal" class="block text-gray-700 text-sm font-bold mb-2">Harga Awal:</label>
                                    <input type="number" name="harga_awal" id="harga_awal" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                </div>
                                <div class="mb-4">
                                    <label for="diskon" class="block text-gray-700 text-sm font-bold mb-2">Diskon (%):</label>
                                    <input type="number" name="diskon" id="diskon" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                </div>
                                <div class="mb-4">
                                    <label for="harga_akhir" class="block text-gray-700 text-sm font-bold mb-2">Harga Akhir:</label>
                                    <input type="number" name="harga_akhir" id="harga_akhir" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" readonly>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" name="total" id="total_input">

                        <div class="flex items-center justify-between mt-6">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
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
            const jenisButtons = document.querySelectorAll('.jenis-button');
            const formContents = document.querySelectorAll('.form-content');
            const jenisInput = document.getElementById('jenis_pendapatan_input');
            const formUmum = document.getElementById('form-umum');
            const totalInput = document.getElementById('total_input');

            // Form Caffe
            const caffeForm = document.getElementById('form-caffe');
            const jumlahItem = document.getElementById('jumlah_item');
            const hargaSatuan = document.getElementById('harga_satuan');

            // Form Seluncuran
            const seluncuranForm = document.getElementById('form-seluncuran');
            const tiketTerjual = document.getElementById('tiket_terjual');
            const hargaTiket = document.getElementById('harga_tiket');

            // Form ATV
            const atvForm = document.getElementById('form-atv');
            const jumlahSewa = document.getElementById('jumlah_sewa');
            const tarifSewa = document.getElementById('tarif_sewa');

            // Form Sewa Tempat
            const sewaTempatForm = document.getElementById('form-sewa-tempat');
            const hargaAwal = document.getElementById('harga_awal');
            const diskon = document.getElementById('diskon');
            const hargaAkhir = document.getElementById('harga_akhir');

            // Fungsi untuk menghitung total berdasarkan form yang aktif
            function calculateTotal() {
                let total = 0;
                let activeFormId = null;

                // Tentukan form mana yang sedang aktif
                formContents.forEach(form => {
                    if (!form.classList.contains('hidden')) {
                        activeFormId = form.id;
                    }
                });

                if (activeFormId === 'form-caffe') {
                    const jumlah = parseFloat(jumlahItem.value) || 0;
                    const harga = parseFloat(hargaSatuan.value) || 0;
                    total = jumlah * harga;
                } else if (activeFormId === 'form-seluncuran') {
                    const jumlah = parseFloat(tiketTerjual.value) || 0;
                    const harga = parseFloat(hargaTiket.value) || 0;
                    total = jumlah * harga;
                } else if (activeFormId === 'form-atv') {
                    const jumlah = parseFloat(jumlahSewa.value) || 0;
                    const tarif = parseFloat(tarifSewa.value) || 0;
                    total = jumlah * tarif;
                } else if (activeFormId === 'form-sewa-tempat') {
                    const harga_awal = parseFloat(hargaAwal.value) || 0;
                    const diskon_persen = parseFloat(diskon.value) || 0;
                    total = harga_awal - (harga_awal * (diskon_persen / 100));
                    hargaAkhir.value = total;
                }

                totalInput.value = total;
            }

            // Event listener untuk tombol jenis pendapatan
            jenisButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Reset styling tombol
                    jenisButtons.forEach(btn => btn.classList.remove('bg-blue-500', 'text-white'));
                    
                    // Tambahkan styling ke tombol yang aktif
                    this.classList.add('bg-blue-500', 'text-white');

                    // Sembunyikan semua form khusus
                    formContents.forEach(form => form.classList.add('hidden'));

                    // Tampilkan form umum dan form khusus yang sesuai
                    formUmum.classList.remove('hidden');
                    const jenis = this.getAttribute('data-jenis');
                    jenisInput.value = jenis;

                    if (jenis === 'Caffe / Wifi / Parkir') {
                        caffeForm.classList.remove('hidden');
                    } else if (jenis === 'Seluncuran') {
                        seluncuranForm.classList.remove('hidden');
                    } else if (jenis === 'ATV') {
                        atvForm.classList.remove('hidden');
                    } else if (jenis === 'Sewa Tempat') {
                        sewaTempatForm.classList.remove('hidden');
                    }
                    calculateTotal(); // Hitung total setelah form baru ditampilkan
                });
            });

            // Event listener untuk perhitungan total otomatis
            const inputsToCalculate = [jumlahItem, hargaSatuan, tiketTerjual, hargaTiket, jumlahSewa, tarifSewa, hargaAwal, diskon];
            inputsToCalculate.forEach(input => {
                if (input) {
                    input.addEventListener('input', calculateTotal);
                }
            });
        });
    </script>
</x-app-layout>