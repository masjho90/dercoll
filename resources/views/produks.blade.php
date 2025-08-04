@extends('layouts.main')
@section('content')
    <div class="container">
        <div class="row justify-content-center my-5">
            <div class="col-md-8">
                <h2 class="mt-5">{{ $produk->title }}</h2>
                <p>By. <a href="/produk?user={{ $produk->user->username }}"
                        class="text-decoration-none">{{ $produk->user->name }}</a> in <a
                        href="/produk?category={{ $produk->category->slug }}">{{ $produk->category->name }}</a></p>
                @if ($produk->image)
                    <div style="max-height: 1000px; overflow:hidden;">
                        <img src="{{ asset('storage/' . $produk->image) }}" alt="{{ $produk->category->name }}"
                            class="img-fluid">
                    </div>
                @else
                    <img src="https://source.unsplash.com/1200x400?{{ $produk->category->name }}"
                        alt="{{ $produk->category->name }}" class="img-fluid">
                @endif

                <h4 class="mt-3">Klik icon dibawah untuk membeli produk</h4>

                {{-- @if ($produk->tiktok)
                    <a href="{{ $produk->tiktok }}" target="_blank"><img src="{{ asset('assets/img/tiktok.webp') }}"
                            width="38" alt=""></a>
                @endif
                @if ($produk->shopee)
                    <a href="{{ $produk->shopee }}" target="_blank"><img src="{{ asset('assets/img/shopee.png') }}"
                            width="32" alt=""></a>
                @endif

                <a href="https://wa.me/6285740800969" class="whatsapp">
                    <i style="font-size:40px" class="bx bxl-whatsapp"></i>
                </a> --}}

                <div style="display: flex; align-items: center; gap: 10px;">
                @if ($produk->tiktok)
                    <a href="{{ $produk->tiktok }}" target="_blank">
                        <img src="{{ asset('assets/img/tiktok.webp') }}" width="40" alt="TikTok">
                    </a>
                @endif

                @if ($produk->shopee)
                    <a href="{{ $produk->shopee }}" target="_blank">
                        <img src="{{ asset('assets/img/shopee.png') }}" width="38" alt="Shopee">
                    </a>
                @endif

                <a href="https://wa.me/6285740800969" class="whatsapp" target="_blank" rel="noopener noreferrer" aria-label="Chat WhatsApp">
                    <i class="bx bxl-whatsapp" style="font-size:38px; color: #25D366;"></i>
                </a>
                </div>


                {{-- @if ($produk->whatsapp)
                    <a href="{{ $produk->whatsapp }}" target="_blank"><img src="{{ asset('assets/img/shopee.png') }}"
                            width="32" alt=""></a>
                @endif --}}

                <article class="my-3">
                    {!! $produk->body !!}
                </article>
                <a href="/produk" class="bi bi-arrow-left btn btn-success"> Kembali ke halaman produk</a>
            </div>
        </div>
    </div>
    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>
@endsection
