<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // menampilkan jumlah produk
        $jumlahProduk = Product::count();

        // menghitung total klik
        $jumlahKlikProduk = Product::sum('click');

        // menampilkan jumlah kategori produk
        $jumlahKategoriProduk = ProductCategory::count();


        return view(
            'dashboard',
            compact(
                'jumlahProduk',
                'jumlahKlikProduk',
                'jumlahKategoriProduk'
                )
            );
    }
}