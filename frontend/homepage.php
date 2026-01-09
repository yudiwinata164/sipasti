<?php include 'frontend/templates/head.php'; ?>
<?php include 'frontend/templates/navbar.php'; ?>


<section class="section-frame br-fix mt-3">
    <div class="wrapper image-wrapper rounded-xl bg-cover bg-image" data-image-src="<?= BASE_URL ?>/assets/img/banner-hero.png">
        <div class="container pt-22 pt-lg-21 pb-9 pb-lg-15">
            <div class="row">
                <div class="col-md-9 col-lg-8 col-xl-7 col-xxl-6" data-cues="zoomIn" data-group="page-title" data-interval="-200" data-delay="500">
                    <h1 class="display-4 text-light">Deteksi Dini Stunting Balita Secara Cepat dan Informatif</h1>
                    <p class="text-light fs-16">SiPASTI membantu mendeteksi risiko stunting balita secara cepat berbasis sistem pakar.</p>
                    <a href="<?= BASE_URL ?>/cek-stunting" class="btn btn-outline-light rounded-pill btn-sm">Cek Gejala Stunting Pada Balita</a>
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
                <h2 class="fs-16 text-uppercase text-gradient gradient-8 mb-3">Tentang Stunting</h2>
                <h3 class="display-4 mb-4 me-lg-n5">Stunting Masih Menjadi Tantangan Kesehatan Anak</h3>
                <p class="mb-6">Stunting masih menjadi salah satu permasalahan kesehatan utama pada balita di Indonesia. Kondisi ini tidak hanya berdampak pada pertumbuhan fisik anak, tetapi juga berpengaruh terhadap perkembangan otak, kemampuan belajar, serta produktivitas di masa depan.</p>
            </div>
        </div>
    </div>
</section>

<section class="wrapper bg-light">
    <div class="container py-14 py-md-16">
        <h2 class="display-4 mb-3">Langkah Cek Stunting</h2>
        <p class="lead mb-8">Bagaimana Cara Menggunakan Website SiPASTI?</p>
        <div class="row gx-lg-8 gx-xl-12 gy-6 process-wrapper line">
            <div class="col-md-6 col-lg-4">
                <span class="icon btn btn-circle btn-lg btn-soft-primary pe-none mb-4">
                    <span class="number">01</span>
                </span>
                <h4 class="mb-1">Buka Halaman Cek Stunting</h4>
                <p class="mb-0">Akses halaman cek stunting untuk memulai proses deteksi dini berdasarkan data pertumbuhan.</p>
                <a href="<?= BASE_URL ?>/cek-stunting" class="more hover link-navy">Mulai Cek Stunting</a>
            </div>
            <div class="col-md-6 col-lg-4">
                <span class="icon btn btn-circle btn-lg btn-primary pe-none mb-4">
                    <span class="number">02</span>
                </span>
                <h4 class="mb-1">Masukkan Data dengan Akurat</h4>
                <p class="mb-0">Masukkan data umur, jenis kelamin, tinggi badan, dan berat badan balita sesuai kondisi sebenarnya untuk mendapatkan hasil analisis yang lebih tepat.</p>
            </div>
            <div class="col-md-6 col-lg-4">
                <span class="icon btn btn-circle btn-lg btn-soft-primary pe-none mb-4">
                    <span class="number">03</span>
                </span>
                <h4 class="mb-1">Lihat Hasil Analisis</h4>
                <p class="mb-0">Sistem akan menampilkan hasil analisis risiko stunting beserta tingkat keyakinan sebagai informasi awal yang bersifat edukatif.</p>
            </div>
        </div>
    </div>
</section>



<?php include 'frontend/templates/footer.php'; ?>