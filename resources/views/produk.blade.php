@extends('layouts.main')    
@section('content')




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


<div class="container">
  <div class="row mt-5">
    <h1 class="mt-4 text-center"><strong>{{ $title }}</strong></h1>
      <div class="row justify-content-center my-3">
        <div class="col-md-6">
            <form action="/produk">
                @if (request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                @if (request('user'))
                    <input type="hidden" name="user" value="{{ request('user') }}">
                @endif
                <div class="input-group mb-3">
                    <input type="text" class="form-control" placeholder="Search..." name="search" value="{{
                        request('search') }}">
                    <button class="btn btn-danger" type="submit">Cari</button>
                  </div>
            </form>
        </div>
      </div>
        @forelse ($produk as $produksi)
        <div class="col-md-4 my-3">
            <div class="card h-100">
                <div class="position-absolute px-3 py-2" style="background-color: rgba(0, 0, 0, 0.7)"> <a href="/produk?category={{ $produksi->category->slug }}" class="text-white text-decoration-none">{{ $produksi->category->name }}</a></div>

                    @if ($produksi->image)
                        <img src="{{ asset('storage/' . $produksi->image) }}" alt="{{ $produksi->category->name }}" class="img-fluid">
                    @else
                        <img src="https://source.unsplash.com/500x400?{{ $produksi->category->name }}" class="card-img-top" alt="{{ $produksi->category->name }}">    
                    @endif
                
                <div class="card-body">
                  <h5 class="card-title">{{ $produksi->title }}</h5>
                        <p>
                            <small class="text-muted">
                                By. <a href="/produk?user={{ $produksi->user->username}}" class="text-decoration-none">{{ $produksi->user->name }}</a> {{ $produksi->created_at->diffForHumans() }}
                            </small>
                        </p>
                  <a href="/produk/{{ $produksi->slug }}" class="bi bi-arrow-right btn btn-outline-success"> Selengkapnya</a>
                </div>
              </div>
        </div>
        @empty 
            <h1 class="my-4 text-center"><strong>Teks tidak ditemukan!</strong></h1>
                <div class="d-grid gap-2 col-6 mx-auto">
                    <a href="/produk" class="my-4 bi bi-arrow-left btn btn-success"> Kembali ke halaman produk</a>
                </div>
        @endforelse
    </div>
</div>

{{-- untuk $potsa bisa bebas namanya --}}

{{-- @else 
        <p class="text-center fs-4">No post found.</p>
    
@endif --}}

<div class="d-flex justify-content-end">
    {{ $produk->links()}}
    {{-- {{ $post->links()}} untuk paginator atau halaman page --}}
</div>


      <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
@endsection
   