<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Pembukuan Rest Area') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("Selamat Datang di Aplikasi Pembukuan Rest Area!") }}
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-bold">Total Pendapatan</h3>
                        <p class="mt-2 text-2xl font-semibold">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                        <p class="text-sm text-gray-500">Jumlah keseluruhan</p>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-bold">Total Pengeluaran</h3>
                        <p class="mt-2 text-2xl font-semibold">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
                        <p class="text-sm text-gray-500">Jumlah keseluruhan</p>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-bold">Laba Kotor</h3>
                        <p class="mt-2 text-2xl font-semibold text-green-600">Rp {{ number_format($labaKotor, 0, ',', '.') }}</p>
                        <p class="text-sm text-gray-500">Laba kotor = Total Pendapatan</p>
                    </div>
                </div>
                
                <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-lg font-bold">Laba Bersih</h3>
                        <p class="mt-2 text-2xl font-semibold text-green-600">Rp {{ number_format($labaBersih, 0, ',', '.') }}</p>
                        <p class="text-sm text-gray-500">Laba bersih = Laba kotor - Pengeluaran</p>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold">Grafik Performa Bulanan</h3>
                    <div class="mt-4 p-8 bg-gray-50 rounded-lg text-center text-gray-500">
                        <p>Area untuk grafik akan ditampilkan di sini. (Perlu integrasi library grafik)</p>
                    </div>
                </div>
            </div>

            
        </div>
    </div>
</x-app-layout>