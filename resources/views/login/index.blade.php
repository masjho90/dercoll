@extends('layouts.main')
@section('content')
<div class="row justify-content-center my-5">
    <div class="col-lg-4 my-5">
        @if(session()->has('sukses'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('sukses') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session()->has('loginError'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('loginError') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <main class="form-signin my-5">
            <h1 class="logo me-auto text-center">Silahkan Masuk</h1>
            <form action="/login" method="post">
                @csrf
            <div class="form-floating">
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror " id="email" placeholder="name@example.com" autofocus required value="{{ old('email') }}">
                <label for="floatingInput">Email address</label>
                @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            <div class="form-floating">
                <input type="password" name="password" class="form-control" id="password" placeholder="Password" required>
                <label for="floatingPassword">Password</label>
            </div>
            <button class="w-100 btn btn-lg btn-success" type="submit">Login</button>
            </form>
            <small class="d-block text-center mt-3">Belum Registrasi? <a href="/register">Registrasi Sekarang!</a></small>
            <p class="mt-2 mb-3 text-center text-muted">&copy; Sulthons</p>
        </main>
    </div>
</div>
@endsection