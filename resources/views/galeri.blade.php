@extends('layouts.main')
@section('content')
    <div class="container">
        <div class="row mt-5">
            <h1 class="mt-4 text-center"><strong>{{ $title }}</strong></h1>
            {{-- @if ($produk->count())
    <div class="card mb-3">
        @if ($produk[0]->image)
        <div style="max-height: 400px; overflow:hidden;">
            <img src="{{ asset('storage/' . $produk[0]->image) }}" alt="{{ $produk[0]->category->name }}" class="img-fluid">
        </div>
     @else
            <img src="https://source.unsplash.com/1200x400?{{ $produk[0]->category->name }}" class="card-img-top" alt="..."> 
        @endif
        <div class="card-body text-center">
        <h3 class="card-title"><a href="/produk/{{ $produk[0]->slug }}" class="text-decoration-none text-dark">{{ $produk[0]->title }}</a></h3>
        <p>
            <small class="text-muted">
                By. <a href="/produk?user={{ $produk[0]->user->username}}" class="text-decoration-none">{{ $produk[0]->user->name }}</a> in <a href="/produk?category={{ $produk[0]->category->slug }}">{{ $produk[0]->category->name }}</a> {{ $produk[0]->created_at->diffForHumans() }}
            </small>
        </p>
        <p class="card-text">{{ $produk[0]->excerpt }}</p>

        <a href="/produk/{{ $produk[0]->slug }}" class="text-decoration-none btn btn-success">Read more..</a>
        </div>
    </div> --}}


            @forelse ($galeries as $galeri)
                <div class="col-md-4 my-3">
                    <div class="card h-100">
                        @if ($galeri->gambar)
                            <img src="{{ asset('storage/' . $galeri->gambar) }}" alt="{{ $galeri->judul }}" class="img-fluid">
                        @else
                            <h3 class="mt-5 text-center">Belum ada gambar tersedia</h3>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $galeri->judul }}</h5>
                            <p class="card-text">{{ $galeri->deskripsi }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <h3 class="mt-5">Belum ada gambar tersedia</h3>
            @endforelse
        </div>
    </div>


    <div class="d-flex justify-content-end">
        {{ $galeries->links() }}
    </div>


    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>
@endsection
