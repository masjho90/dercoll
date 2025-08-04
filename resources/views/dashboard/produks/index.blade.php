@extends('dashboard.layouts.main')

@section('container')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Postingan</h1>
    </div>

    @if (session()->has('success'))
        <div class="alert alert-success col-lg-9" role="alert">
            {{ session('success') }}
            {{-- session('succes') succes di ambil dari function di dasboardpostcontroller di function store --}}
        </div>
    @endif

    <div class="table-responsive col-lg-9">
        <a href="/dashboard/produks/create" class="btn btn-primary mb-3"><span data-feather="plus-circle"></span> Buat Post
            Baru</a>
        <table class="table table-striped table-sm">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Title</th>
                    <th scope="col">Category</th>
                    <th scope="col">Link Tiktok</th>
                    <th scope="col">Link Shopee</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($produks as $produkss)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $produkss->title }}</td>
                        <td>{{ $produkss->category->name }}</td>
                        <td>{{ $produkss->tiktok }}</td>
                        <td>{{ $produkss->shopee }}</td>
                        <td>
                            <a href="/dashboard/produks/{{ $produkss->slug }}" class="badge bg-info"><span
                                    data-feather="eye"></span></a>
                            <a href="/dashboard/produks/{{ $produkss->slug }}/edit" class="badge bg-warning"><span
                                    data-feather="edit"></span></a>
                            <form action="/dashboard/produks/{{ $produkss->slug }}" method="post" class="d-inline">
                                @method('delete')
                                @csrf
                                <button class="badge bg-danger border-0"
                                    onclick="return confirm('Apakah Anda Yakin?')"><span
                                        data-feather="trash-2"></span></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
