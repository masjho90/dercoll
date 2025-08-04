@extends('layouts.main')
@section('content')

      <!-- ======= Hero Section ======= -->
  <section id="hero">
    <div id="heroCarousel" data-bs-interval="4000" class="carousel slide carousel-fade" data-bs-ride="carousel">

      <div class="carousel-inner" role="listbox">

        <!-- Slide 1 -->
        <div class="carousel-item active" style="background-image: url(assets/img/slide/konveksi1.jpeg);">
          <div class="carousel-container">
            <div class="carousel-content animate__animated animate__fadeInUp">
              <h2>Selamat Datang di Website Resmi <span>Derra Collection</span></h2>
              <p>Konveksi yang berfokus pada pembuatan pakaian berkualitas. Kami berkomitmen untuk memberikan produk yang nyaman, modis, dan terjangkau kepada pelanggan kami.</p>
              <div class="text-center"><a href="/produk" class="btn-get-started">Lihat Produk</a></div>
            </div>
          </div>
        </div>

        <!-- Slide 2 -->
        <div class="carousel-item" style="background-image: url(assets/img/slide/konveksi2.jpeg);">
          <div class="carousel-container">
            <div class="carousel-content animate__animated animate__fadeInUp">
              <h2>Selamat Datang di Website Resmi <span>Derra Collection</span></h2>
              <p>Kami memadukan kreativitas dengan kenyamanan, sehingga setiap produk kami menjadi pilihan yang tepat untuk gaya sehari-hari.</p>
              <div class="text-center"><a href="/produk" class="btn-get-started">Lihat Produk</a></div>
            </div>
          </div>
        </div>

        <!-- Slide 3 -->
        <div class="carousel-item" style="background-image: url(assets/img/slide/konveksi3.jpeg);">
          <div class="carousel-container">
            <div class="carousel-content animate__animated animate__fadeInUp">
              <h2>Selamat Datang di Website Resmi <span>Derra Collection</span></h2>
              <p>Kami memulai dari skala kecil sebagai home industri, namun semangat dan dedikasi kami membawa kami berkembang pesat.</p>
              <div class="text-center"><a href="/produk" class="btn-get-started">Lihat Produk</a></div>
            </div>
          </div>
        </div>

      </div>

      <a class="carousel-control-prev" href="#heroCarousel" role="button" data-bs-slide="prev">
        <span class="carousel-control-prev-icon bi bi-chevron-left" aria-hidden="true"></span>
      </a>

      <a class="carousel-control-next" href="#heroCarousel" role="button" data-bs-slide="next">
        <span class="carousel-control-next-icon bi bi-chevron-right" aria-hidden="true"></span>
      </a>

      <ol class="carousel-indicators" id="hero-carousel-indicators"></ol>

    </div>
  </section><!-- End Hero -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

@endsection
