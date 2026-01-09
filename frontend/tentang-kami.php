<?php include 'frontend/templates/head.php'; ?>
<?php include 'frontend/templates/navbar.php'; ?>


<section class="section-frame br-fix mt-3">
    <div class="wrapper rounded-xl bg-primary">
        <div class="container pt-17 pt-lg-20 pb-9 pb-lg-15">
            <div class="row">
                <div class="col-md-9 col-lg-8 col-xl-7 col-xxl-6" data-cues="zoomIn" data-group="page-title" data-interval="-200" data-delay="500">
                    <h1 class="display-4 text-light">Tentang Kami</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb text-secondary mb-0 fs-16">
                            <li class="breadcrumb-item">
                                <a href="index.php" class="text-light text-decoration-none">Beranda</a>
                            </li>
                            <li class="breadcrumb-item active text-light" aria-current="page">
                                Tentang Kami
                            </li>
                        </ol>
                    </nav>

                </div>
            </div>
        </div>
    </div>
</section>

<section class="wrapper">
    <div class="container py-14 py-md-16">
        <div class="row gx-md-8 gy-10 align-items-center">
            <div class="col-lg-6 offset-lg-1 order-lg-2 position-relative">
                <figure class="rounded"><img class="img-fluid" src="<?= BASE_URL ?>/assets/img/about.avif" alt="" /></figure>
                <div class="card shadow-lg position-absolute text-center d-none d-md-block" style="bottom: 10%; left: -10%;">
                    <div class="card-body p-6">
                        <div class="progressbar semi-circle yellow mb-3" data-value="21"></div>
                        <h4 class="mb-0">Balita mengalami stunting</h4>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <h2 class="fs-16 text-uppercase text-gradient gradient-8 mb-3">Tentang Kami</h2>
                <h3 class="display-4 mb-4 me-lg-n5">Apa Itu SiPASTI?</h3>
                <p class="mb-6">SiPASTI (Sistem Pakar Stunting) adalah aplikasi berbasis web yang dikembangkan menggunakan metode sistem pakar dengan pendekatan Forward Chaining. Aplikasi ini memproses data umur, jenis kelamin, tinggi badan, dan berat badan balita untuk memberikan hasil diagnosis awal terkait risiko stunting.</p>
                <p class="mb-6">Aplikasi ini tidak menggantikan peran tenaga medis, namun berfungsi sebagai alat bantu edukatif untuk meningkatkan kesadaran masyarakat terhadap pentingnya pemantauan tumbuh kembang anak.</p>
            </div>
        </div>
    </div>
</section>
<?php include 'frontend/templates/footer.php'; ?>