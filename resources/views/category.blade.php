@extends('layouts.main')
@section('content')
    <h1 class="mb-5">Produk Category : {{ $category }}</h1>

    @foreach ($produk as $produks)
        <article class="mb-5">
            <h2>
                <a href="/produk/{{ $produks->slug }}">{{ $produks->title }}</a>
            </h2>
            <p>{{ $produks->excerpt }}</p>
        </article>
    @endforeach

@endsection
