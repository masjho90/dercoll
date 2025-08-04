<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\User;

class ProdukController extends Controller
{
    public function index()
    // untuk nama seperti index dan show bisa di ganti bebas
    {
        $title = "";
        if(request('category')) {
            $category = Category::firstWhere('slug', request('category'));
            $title = ' di ' . $category->name;
        }

        if(request('user')) {
            $user = User::firstWhere('username', request('user'));
            $title = ' by ' . $user->name;
        }

        return view('produk', [
            "title" => "PRODUK" . $title,
            // "post" => Post::all() cara 1
            "produk" => Produk::with(['user', 'category'])->latest()->filter(request(['search', 'category', 'user']))->paginate(9)->withQueryString()
            
        ]);
        // fungsi "post" => Post::all() untuk menampilkan semua data di post tapi random
        // sedangkan "post" => Post::latest()->get() untuk menampilkan semua data di post berdasarkan data terbaru
        // dan ada tambahan method with([ '','']) berfungsi untuk mengatasi problem N+1 bisa mengurangi aktifitas query berlebihan
        // penjelasan paginate dan querystring ada di playlist serach dan pagination
    }

    public function show(Produk $produksi)
    {
        return view('produks', [
            "title" => "Single Post",
            "produk" => $produksi
        ]);
    }
    // untuk variable $postsi itu dari route web single post dan ini adalah istilah route model binding
}
