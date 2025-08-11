@extends('layout')

@section('title', 'OnlineStore')

@section('banner')
    @include('banner')
@endsection

@section('header')
    <h2 class="text-3xl font-semibold text-center mt-6">Our Products</h2>
@endsection

@section('content')
    <main class="flex flex-col justify-center items-center container mx-auto mt-4 px-4">

        <div class="flex justify-center">
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6 max-w-6xl w-full px-4">
                
                {{-- Product Card --}}
                @foreach ($products as $product)
                <div class="bg-white shadow rounded-lg overflow-hidden">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="Product Image" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold">{{ $product->name }}</h3>
                        <p class="text-green-600 font-bold mb-2">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                        <a href="{{ route('product.click', $product->id) }}"
                            target="_blank"
                            class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 w-full">Buy Now</a>
                    </div>
                </div>
                @endforeach

            </div>   
        </div>

        <div class="mt-4 flex justify-center">
            {{-- Pagination Links --}}
            <div class="mt-4">
                {{ $products->links() }}
            </div>
        </div>

    </main>
@endsection
