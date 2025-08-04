@extends('dashboard.layouts.main')

@section('container')
    <div class="container">
        <div class="row my-3">
            <div class="col-lg-8">
                <h2 class="mb-3">{{ $galeri->title }}</h2>
                <a href="/dashboard/galeri" class="btn btn-success"><span data-feather="arrow-left"></span> Kembali ke
                    Galeri</a>
                <a href="/dashboard/galeri/{{ $galeri->id }}/edit" class="btn btn-warning"><span data-feather="edit"></span>
                    Edit</a>
                <form action="/dashboard/galeri/{{ $galeri->id }}" method="post" class="d-inline">
                    @method('delete')
                    @csrf
                    <button class="btn btn-danger" onclick="return confirm('Apakah Anda Yakin?')"><span
                            data-feather="trash-2"></span> Hapus</button>
                </form>

                <h5 class="mt-3">{{ $galeri->judul }}</h5>
                @if ($galeri->gambar)
                    <div style="max-height: 350px; overflow:hidden;">
                        <img src="{{ asset('storage/' . $galeri->gambar) }}" alt="{{ $galeri->judul }}"
                            class="img-fluid mt-3">
                    </div>
                @else
                    <img src="https://source.unsplash.com/1200x400?{{ $galeri->category->name }}"
                        alt="{{ $galeri->category->name }}" class="img-fluid mt-3">
                @endif
            </div>
        </div>
    </div>
@endsection
