<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class DashboardProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.produks.index', [
            'produks' => Produk::where('user_id', auth()->user()->id)->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.produks.create', [
            'categories' => Category::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|max:255',
            'slug' => 'required|unique:produks',
            'category_id' => 'required',
            'image' => 'image|file|max:1024',
            'shopee' => 'string',
            'tiktok' => 'string',
            // 'whatsapp' => 'string',
            'body' => 'required'
        ]);

        if ($request->file('image')) {
            $validatedData['image'] = $request->file('image')->store('produk-images');
        }

        $validatedData['user_id'] = auth()->user()->id;
        $validatedData['excerpt'] = Str::limit(strip_tags($request->body), 200);

        Produk::create($validatedData);

        return redirect('/dashboard/produks')->with('success', 'Post baru telah di tambahkan !');
    }

    /**
     * Display the specified resource.
     */
    public function show(Produk $produk)
    {
        return view('dashboard.produks.show', [
            'produk' => $produk
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produk $produk)
    {
        return view('dashboard.produks.edit', [
            'produk' => $produk,
            'categories' => Category::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produk $produk)
    {
        $rules = [
            'title' => 'required|max:255',
            'category_id' => 'required',
            'image' => 'image|file|max:1024',
            'body' => 'required',
            'shopee' => 'string',
            'tiktok' => 'string',
            // 'whatsapp' => 'string',
        ];


        if ($request->slug != $produk->slug) {
            $rules['slug'] = 'required|unique:produks';
        }
        $validatedData = $request->validate($rules);

        if ($request->file('image')) {
            if ($request->oldImage) {
                Storage::delete($request->oldImage);
            }
            $validatedData['image'] = $request->file('image')->store('produk-images');
        }

        $validatedData['user_id'] = auth()->user()->id;
        $validatedData['excerpt'] = Str::limit(strip_tags($request->body), 200);

        Produk::where('id', $produk->id)
            ->update($validatedData);

        return redirect('/dashboard/produks')->with('success', 'Post telah di Edit !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produk $produk)
    {

        if ($produk->image) {
            Storage::delete($produk->image);
        }
        Produk::destroy($produk->id);

        return redirect('/dashboard/produks')->with('success', 'Post telah di hapus !');
    }
}