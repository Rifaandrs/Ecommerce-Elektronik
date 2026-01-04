@extends('layouts.master')

@section('content')
<main class="main">

    <section id="hero" class="hero section" style="padding: 100px 0; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
        <div class="container">
            <div class="row align-items-center">
                
                <div class="col-lg-6" data-aos="fade-up">
                    <div class="hero-content">
                        <span class="badge rounded-pill bg-danger mb-3" style="padding: 8px 20px;">
                            <i class="bi bi-lightning-charge-fill me-2"></i>New Technology is Here
                        </span>
                        
                        <h1 class="display-4 fw-bold mb-4" style="color: #212529; line-height: 1.2;">
                            Upgrade Gaya Hidup Digital Anda di <span class="text-danger">Rifaand's Shop</span>
                        </h1>
                        
                        <p class="lead text-muted mb-5">
                            Pusat belanja elektronik terpercaya. Dapatkan produk original, bergaransi resmi, dan pelayanan teknis terbaik hanya dalam satu genggaman.
                        </p>

                        <div class="d-flex flex-wrap gap-3 mb-5">
                            <a href="/produk" class="btn btn-danger btn-lg px-5 py-3 shadow">
                                <i class="bi bi-cart4 me-2"></i>Belanja Sekarang
                            </a>
                            <a href="/tentang" class="btn btn-outline-dark btn-lg px-5 py-3">
                                Tentang Kami
                            </a>
                        </div>

                        <div class="row border-top pt-4 g-4">
                            <div class="col-6 col-md-4">
                                <h4 class="fw-bold mb-0">100%</h4>
                                <small class="text-muted">Original Brands</small>
                            </div>
                            <div class="col-6 col-md-4">
                                <h4 class="fw-bold mb-0">24/7</h4>
                                <small class="text-muted">Tech Support</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mt-5 mt-lg-0" data-aos="zoom-in" data-aos-delay="200">
                    <div class="hero-visual position-relative text-center">
                        <img src="assets/img/dua.jpeg" alt="Rifaands Electronic" class="img-fluid shadow-lg rounded-4" style="max-height: 500px; object-fit: cover;">
                        
                        <div class="position-absolute bottom-0 start-0 bg-white p-3 shadow rounded-3 border-start border-danger border-4 mb-4 ms-n2" style="max-width: 200px;">
                            <p class="small fw-bold mb-1">Flash Sale!</p>
                            <h5 class="text-danger fw-bold mb-0">Hemat 40%</h5>
                            <small class="text-muted">Khusus Minggu Ini</small>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

</main>
@endsection