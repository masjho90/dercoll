@extends('dashboard.layouts.main')
@section('container')

  <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Selamat Datang Admin "{{ auth()->user()->name }}"</h1>
  </div>

  <p class="mt-3">
    Derra Collection adalah pusat pembuatan konveksi sederhana yang berlokasi di Jl. Nggulon No.RT03, RW.02, Ds, Krajan, Gemiring Lor, Kec. Nalumsari, Kabupaten Jepara, Jawa Tengah 59466.
    Kami berdiri sejak tahun 2010 dan telah membantu banyak pelanggan dengan kebutuhan konveksi sederhana dan custom.Kami spesialis dalam pembuatan konveksi sederhana, termasuk celana panjang, celana training, celana anak , dan sejenisnya. 
    Kami menyediakan layanan pembuatan konveksi custom sesuai keinginan pelanggan, 
    sehingga setiap produk yang kami buat menjadi unik dan berbeda.
  </p>

  <p>
    Sejak dimulai pada tahun 2010, Derra Collection telah menjadi destinasi favorit bagi mereka yang mencari pakaian yang tidak hanya mencerminkan gaya personal,
    tetapi juga menunjukkan dedikasi kami terhadap kualitas dan keunikan desain.
    Derra Collection selalu berusaha memberikan yang terbaik dalam pakaian berkualitas tinggi yang nyaman dan stylish.
  </p>

  <p>
    Derra Collection memprioritaskan kualitas dalam setiap langkah produksi. Kami menggunakan bahan-bahan terbaik untuk memastikan setiap produk kami memberikan kenyamanan dan daya tahan yang baik.
    Jam operasional kami adalah 07.00 - 16.00 WIB (Senin - Sabtu). Anda dapat mengunjungi kami atau menghubungi kami melalui nomor HP atau email yang tertera di atas untuk mendapatkan informasi lebih lanjut.

  </p>


  <div class="text-center mt-5">
    <img src="{{ asset ('assets/img/iconderra.png') }}" class="rounded" alt="...">
  </div>

  
@endsection