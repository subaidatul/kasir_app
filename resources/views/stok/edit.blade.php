<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Stok') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('stok.update', $stok->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="unit_usaha_id" class="block text-gray-700 text-sm font-bold mb-2">Unit Usaha:</label>
                            <select name="unit_usaha_id" id="unit_usaha_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                <option value="" disabled>Pilih Unit Usaha</option>
                                @foreach ($unitUsahas as $unit)
                                    <option value="{{ $unit->id }}" {{ old('unit_usaha_id', $stok->unit_usaha_id) == $unit->id ? 'selected' : '' }}>{{ $unit->nama_unit }}</option>
                                @endforeach
                            </select>
                            @error('unit_usaha_id')
                                <p class="text-red-500 text-xs italic">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="nama_barang" class="block text-gray-700 text-sm font-bold mb-2">Nama Barang:</label>
                            <input type="text" name="nama_barang" id="nama_barang" value="{{ old('nama_barang', $stok->nama_barang) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                            @error('nama_barang')
                                <p class="text-red-500 text-xs italic">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="satuan" class="block text-gray-700 text-sm font-bold mb-2">Satuan:</label>
                            <input type="text" name="satuan" id="satuan" value="{{ old('satuan', $stok->satuan) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                            @error('satuan')
                                <p class="text-red-500 text-xs italic">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="mb-4">
                                <label for="stok_masuk" class="block text-gray-700 text-sm font-bold mb-2">Stok Masuk:</label>
                                <input type="number" name="stok_masuk" id="stok_masuk" value="{{ old('stok_masuk', $stok->stok_masuk) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                @error('stok_masuk')
                                    <p class="text-red-500 text-xs italic">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label for="stok_keluar" class="block text-gray-700 text-sm font-bold mb-2">Stok Keluar:</label>
                                <input type="number" name="stok_keluar" id="stok_keluar" value="{{ old('stok_keluar', $stok->stok_keluar) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                @error('stok_keluar')
                                    <p class="text-red-500 text-xs italic">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="harga" class="block text-gray-700 text-sm font-bold mb-2">Harga:</label>
                            <input type="number" name="harga" id="harga" value="{{ old('harga', $stok->harga) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                            @error('harga')
                                <p class="text-red-500 text-xs italic">{{ $message }}</p>
                            @enderror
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
</x-app-layout>
