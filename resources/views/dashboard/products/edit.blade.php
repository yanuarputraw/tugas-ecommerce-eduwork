<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Produk') }}
        </h2>
    </x-slot>

    @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
            </div>
        @endif
        
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

    <div class="max-w-4xl mx-auto py-10">
        <div class="bg-white shadow rounded-lg p-6">
            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @method('PUT')
                @csrf

                {{-- Nama Produk --}}
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring focus:border-blue-300"
                        value="{{ $product->name }}"
                        required
                    >
                </div>

                {{-- Deskripsi --}}
                <div class="mb-4">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring focus:border-blue-300"
                        required
                    >{{ $product->description }}</textarea>
                </div>

                {{-- Stok --}}
                <div class="mb-4">
                    <label for="stock" class="block text-sm font-medium text-gray-700 mb-1">Stok</label>
                    <input
                        type="number"
                        id="stock"
                        name="stock"
                        value="{{ $product->stock }}"
                        min="0"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring focus:border-blue-300"
                        required
                    >
                </div>

                {{-- Harga --}}
                <div class="mb-4">
                    <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Harga</label>
                    <input
                        type="number"
                        id="price"
                        name="price"
                        value="{{ $product->price }}"
                        min="0"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring focus:border-blue-300"
                        required
                    >
                </div>

                {{-- Gambar Produk --}}
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Saat Ini</label>
                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" class="w-24 h-auto mb-2 border rounded">
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Ganti Gambar Produk</label>
                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept="image/*"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring focus:border-blue-300"
                    >
                </div>

                {{-- Kategori --}}
                <div class="mb-6">
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Kategori Produk</label>
                    <select
                        id="product_category_id"
                        name="product_category_id"
                        class="form-select"
                        required
                    >
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Tombol Aksi --}}
                <div class="flex justify-end space-x-3">
                    <a
                        href="{{ route('products.index') }}"
                        class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300"
                    >
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
                    >
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>

</x-app-layout>