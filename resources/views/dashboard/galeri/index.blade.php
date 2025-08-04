@extends('dashboard.layouts.main')

@section('container')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Galery</h1>
    </div>

    @if (session()->has('success'))
        <div class="alert alert-success col-lg-9" role="alert">
            {{ session('success') }}
            {{-- session('succes') succes di ambil dari function di dasboardgalericontroller di function store --}}
        </div>
    @endif

    <div class="table-responsive col-lg-9">
        <a href="/dashboard/galeri/create" class="btn btn-primary mb-3"><span data-feather="plus-circle"></span> Tambah Gambar
            Baru</a>
        <table class="table table-striped table-sm">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Judul</th>
                    <th scope="col">Deskripsi</th>
                    <th scope="col">Gambar</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($galeries as $galeri)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $galeri->judul }}</td>
                        <td>{{ $galeri->deskripsi }}</td>
                        <td><img src="{{ asset('storage/' . $galeri->gambar) }}" width="200" alt=""></td>
                        <td>
                            <a href="/dashboard/galeri/{{ $galeri->id }}" class="badge bg-info"><span
                                    data-feather="eye"></span></a>
                            <a href="/dashboard/galeri/{{ $galeri->id }}/edit" class="badge bg-warning"><span
                                    data-feather="edit"></span></a>
                            <form action="/dashboard/galeri/{{ $galeri->id }}" method="galeri" class="d-inline">
                                @method('delete')
                                @csrf
                                <button class="badge bg-danger border-0"
                                    onclick="return confirm('Apakah Anda Yakin?')"><span
                                        data-feather="trash-2"></span></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada gambar</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
