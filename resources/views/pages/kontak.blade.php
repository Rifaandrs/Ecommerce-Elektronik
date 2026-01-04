@extends('layouts.master')

@section('content')
<main class="main">

    <div class="page-title">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1 class="heading-title">Hubungi Kami</h1>
              <p class="mb-0">
                Punya pertanyaan mengenai spesifikasi produk atau ketersediaan stok di <strong>Rifaand's Shop</strong>? 
                Tim kami siap membantu Anda menemukan solusi teknologi terbaik.
              </p>
            </div>
          </div>
        </div>
      </div>
      <nav class="breadcrumbs">
        <div class="container">
            <br><br>
        </div>
      </nav>
    </div><section id="contact" class="contact section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row g-5">
          <div class="col-lg-5">
            <div class="contact-info-wrapper">
              <div class="contact-info-item" data-aos="fade-up" data-aos-delay="100">
                <div class="info-icon">
                  <i class="bi bi-geo-alt"></i>
                </div>
                <div class="info-content">
                  <h3>Alamat Toko</h3>
                  <p>Jl. Teknologi No. 123, Jakarta Selatan, Indonesia 12345</p>
                </div>
              </div>

              <div class="contact-info-item" data-aos="fade-up" data-aos-delay="200">
                <div class="info-icon">
                  <i class="bi bi-envelope"></i>
                </div>
                <div class="info-content">
                  <h3>Email Kami</h3>
                  <p>support@rifaandsshop.com</p>
                  <p>sales@rifaandsshop.com</p>
                </div>
              </div>

              <div class="contact-info-item" data-aos="fade-up" data-aos-delay="300">
                <div class="info-icon">
                  <i class="bi bi-clock"></i>
                </div>
                <div class="info-content">
                  <h3>Jam Operasional</h3>
                  <p>Senin - Jumat: 09:00 - 21:00 WIB</p>
                  <p>Sabtu - Minggu: 10:00 - 18:00 WIB</p>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-7">
            <div class="contact-form-card" data-aos="fade-up" data-aos-delay="200">
              <h2>Kirim Pesan</h2>
              <p class="mb-4">Isi formulir di bawah ini untuk konsultasi produk atau bantuan teknis. Kami akan membalas pesan Anda sesegera mungkin.</p>

              <form action="#" method="post" class="php-email-form">
                @csrf
                <div class="row g-4">
                  <div class="col-md-6">
                    <input type="text" class="form-control" name="name" id="name" placeholder="Nama Lengkap" required="">
                  </div>

                  <div class="col-md-6">
                    <input type="email" class="form-control" name="email" id="email" placeholder="Email Anda" required="">
                  </div>

                  <div class="col-12">
                    <input type="text" class="form-control" name="subject" id="subject" placeholder="Subjek (Contoh: Tanya Stok Laptop)" required="">
                  </div>

                  <div class="col-12">
                    <textarea class="form-control" name="message" id="message" placeholder="Tuliskan pesan atau pertanyaan Anda di sini..." rows="6" required=""></textarea>
                  </div>

                  <div class="col-12 text-center">
                    <button type="submit" class="btn btn-primary" style="background-color: #dc3545; border: none; padding: 10px 30px;">Kirim Pesan</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>

      <div class="container-fluid map-container mt-5" data-aos="fade-up" data-aos-delay="200">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126920.24172031153!2d106.759478!3d-6.229728!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x5371bf0fdad786a2!2sJakarta%20Selatan!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid"
          width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>

    </section>

</main>
@endsection