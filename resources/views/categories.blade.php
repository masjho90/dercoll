@extends('layouts.main')
@section('content')
    <div class="container">
        <div class="row my-5">
            <h1 class="my-5 text-center"><strong>PRODUK KATEGORI</strong></h1>
            @foreach ($categories as $category)
            <div class="col-md-4">
                <a href="/produk?category={{ $category->slug }}">
                <div class="card bg-dark text-white mt-5">
                    <div class="card-img-overlay d-flex align-items-center p-0">
                      <h5 class="card-title text-center flex-fill p-4 fs-3" style="background-color: rgba(0, 0, 0, 0.7)">{{ $category->name }}</h5>
                    </div>
                  </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>

@endsection
