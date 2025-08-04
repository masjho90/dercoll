<?php

namespace App\Http\Controllers;

use App\Models\Galery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriContoller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.galeri.index', [
            'active' => 'galeri',
            'galeries' => Galery::all(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.galeri.create', [
            'active' => 'galeri',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'judul' => 'required|max:255',
            'deskripsi' => 'string|nullable',
            'galeri' => 'image|file|max:1024',
        ]);


        if ($request->file('gambar')) {
            $validatedData['gambar'] = $request->file('gambar')->store('galeri');
        }

        Galery::create($validatedData);

        return redirect('/dashboard/galeri')->with('success', 'Gambar baru telah di tambahkan !');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $galeri = Galery::findOrFail($id);
        return view('dashboard.galeri.show', [
            'active' => 'galeri',
            'galeri' => $galeri,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('dashboard.galeri.edit', [
            'active' => 'galeri',
            'galeri' => Galery::findOrFail($id),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'judul' => 'required|max:255',
            'deskripsi' => 'string',
            'gambar' => 'image|file|max:1024',
        ]);

        if ($request->file('gambar')) {
            $validatedData['gambar'] = $request->file('gambar')->store('galeri');
        }

        Galery::where('id', $id)->update($validatedData);

        return redirect('/dashboard/galeri')->with('success', 'Gambar telah di update !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $galeri = Galery::findOrFail($id);
        if ($galeri->gambar) {
            Storage::delete($galeri->gambar);
        }
        Galery::destroy($id);

        return redirect('/dashboard/galeri')->with('success', 'Gambar telah di hapus !');
    }
}