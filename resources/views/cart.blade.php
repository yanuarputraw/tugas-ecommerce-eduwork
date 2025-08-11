@extends('layout')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="max-w-4xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Keranjang Belanja</h1>

    @if(session('cart') && count(session('cart')) > 0)
        <table class="w-full table-auto border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="px-4 py-2 text-left">Produk</th>
                    <th class="px-4 py-2 text-center">Jumlah</th>
                    <th class="px-4 py-2 text-right">Harga</th>
                    <th class="px-4 py-2 text-right">Total</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody>
                @php $grandTotal = 0; @endphp
                @foreach(session('cart') as $id => $item)
                    @php $total = $item['price'] * $item['quantity']; $grandTotal += $total; @endphp
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $item['name'] }}</td>
                        <td class="px-4 py-2 text-center">{{ $item['quantity'] }}</td>
                        <td class="px-4 py-2 text-right">Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                        <td class="px-4 py-2 text-right">Rp {{ number_format($total, 0, ',', '.') }}</td>
                        <td class="px-4 py-2 text-center">
                            <form method="POST" action="{{ route('cart.remove', $id) }}">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="text-right mt-4">
            <strong>Total Belanja: Rp {{ number_format($grandTotal, 0, ',', '.') }}</strong>
        </div>

        <div class="text-right mt-6">
            <a href="{{ route('checkout') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Checkout</a>
        </div>
    @else
        <p class="text-gray-600">Keranjang kamu kosong.</p>
    @endif
</div>
@endsection
