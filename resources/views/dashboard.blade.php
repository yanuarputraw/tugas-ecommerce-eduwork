<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>

     <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                
                <!-- Card: Jumlah Produk -->
                <div class="bg-white shadow rounded-lg p-6">
                    <div class="text-sm font-medium text-gray-500">Jumlah Produk</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $jumlahProduk }}</div>
                </div>

                <!-- Card: Jumlah Klik Produk -->
                <div class="bg-white shadow rounded-lg p-6">
                    <div class="text-sm font-medium text-gray-500">Jumlah Klik Produk</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $jumlahKlikProduk }}</div>
                </div>

                <!-- Card: Jumlah Kategori Produk -->
                <div class="bg-white shadow rounded-lg p-6">
                    <div class="text-sm font-medium text-gray-500">Jumlah Kategori Produk</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $jumlahKategoriProduk }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
