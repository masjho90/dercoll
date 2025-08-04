@extends('dashboard.layouts.main')

@section('container')
    <div class="container">
        <div class="row my-3">
            <div class="col-lg-8">
                <h2 class="mb-3">{{ $produk->title }}</h2>
                <a href="/dashboard/produks" class="btn btn-success"><span data-feather="arrow-left"></span> Kembali ke
                    Postingan</a>
                <a href="/dashboard/produks/{{ $produk->slug }}/edit" class="btn btn-warning"><span data-feather="edit"></span>
                    Edit</a>
                <form action="/dashboard/produks/{{ $produk->slug }}" method="post" class="d-inline">
                    @method('delete')
                    @csrf
                    <button class="btn btn-danger" onclick="return confirm('Apakah Anda Yakin?')"><span
                            data-feather="trash-2"></span> Hapus</button>
                </form>


                @if ($produk->image)
                    <div style="max-height: 1000px; overflow:hidden;">
                        <img src="{{ asset('storage/' . $produk->image) }}" alt="{{ $produk->category->name }}"
                            class="img-fluid mt-3">
                    </div>
                @else
                    <img src="https://source.unsplash.com/1200x400?{{ $produk->category->name }}"
                        alt="{{ $produk->category->name }}" class="img-fluid mt-3">
                @endif

                <p>Link Shopee : <a href="{{ $produk->shopee }}">{{ $produk->shopee }}</a></p>
                <p>Link Tiktok : <a href="{{ $produk->tiktok }}">{{ $produk->tiktok }}</a></p>

                <article class="my-3 fs-5">
                    {!! $produk->body !!}
                </article>
            </div>
        </div>
    </div>
@endsection
