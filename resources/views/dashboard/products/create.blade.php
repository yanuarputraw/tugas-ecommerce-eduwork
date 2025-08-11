<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Produk') }}
        </h2>
    </x-slot>

    @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
            </div>
        @endif
        
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

    <div class="max-w-4xl mx-auto py-10">
        <div class="bg-white shadow rounded-lg p-6">
            <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                @csrf
            
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Nama Produk</label>
                    <input type="text" name="name" class="mt-1 block w-full border border-gray-300 rounded p-2" value="{{ old('name') }}" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                    <textarea name="description" rows="4" class="mt-1 block w-full border border-gray-300 rounded p-2" required>{{ old('description') }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Stok</label>
                    <input type="number" name="stock" class="mt-1 block w-full border border-gray-300 rounded p-2" value="{{ old('stock') }}" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Harga</label>
                    <input type="number" name="price" class="mt-1 block w-full border border-gray-300 rounded p-2" value="{{ old('price') }}" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Gambar Produk</label>
                    <input type="file" name="image" class="mt-1 block w-full">
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700">Kategori Produk</label>
                    <select name="product_category_id" class="mt-1 block w-full border border-gray-300 rounded p-2" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('product_category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                

                <div class="flex justify-end">
                    <a href="{{ route('products.index') }}" class="mr-3 px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">Batal</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
