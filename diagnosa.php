<?php
require 'classes/Rule.php';
require 'classes/Factor.php';
require 'classes/Proses.php';

// ===============================
// AMBIL INPUT USER
// ===============================
$umur   = (int) $_POST['umur'];
$jk     = $_POST['jk'];
$tinggi = (float) $_POST['tinggi'];
$berat  = (float) $_POST['berat'];

// Ambil fakta dari checkbox
$facts = $_POST['facts'] ?? [];

// ===============================
// STANDAR TINGGI BADAN WHO (SIMPLIFIKASI)
// ===============================
$standar = [
    12 => ['L' => 75,  'P' => 74],
    24 => ['L' => 87,  'P' => 86],
    36 => ['L' => 96,  'P' => 95],
    48 => ['L' => 103, 'P' => 102],
    60 => ['L' => 110, 'P' => 109],
];

// ===============================
// CARI UMUR TERDEKAT (FIX ERROR)
// ===============================
$umurTerdekat = null;
$selisihTerkecil = PHP_INT_MAX;

foreach ($standar as $u => $data) {
    $selisih = abs($u - $umur);
    if ($selisih < $selisihTerkecil) {
        $selisihTerkecil = $selisih;
        $umurTerdekat = $u;
    }
}

// Ambil standar TB sesuai umur & jenis kelamin
$tbStandar = $standar[$umurTerdekat][$jk];

// ===============================
// KONVERSI INPUT NUMERIK → FAKTA
// ===============================

// Fakta F1: Tinggi badan di bawah standar (stunting/pendek)
if ($tinggi < ($tbStandar - 7)) {
    $facts[] = 'F1';
}

// Fakta F5: Berat badan tidak naik / rendah
// Rumus sederhana: berat ideal ≈ umur (tahun) × 10
$umurTahun = $umur / 12;
$beratIdeal = $umurTahun * 10;

if ($berat < ($beratIdeal * 0.8)) {
    $facts[] = 'F5';
}

// ===============================
// MESIN INFERENSI (FORWARD CHAINING)
// ===============================
$rules = require 'config/rules.php';
$engine = new Proses($rules);
$results = $engine->infer($facts);

// ===============================
// TENTUKAN HASIL TERAKHIR
// ===============================
if (!empty($results)) {
    arsort($results);
    $status = array_key_first($results);
    $cf = round($results[$status] * 100, 2);
} else {
    $status = 'TIDAK STUNTING';
    $cf = 0;
}

// ===============================
// TAMPILKAN HASIL
// ===============================
include 'frontend/templates/head.php';
// include 'frontend/templates/navbar.php';
?>

<div class="container py-14 py-md-16">
  <div class="row justify-content-center">
    <div class="col-lg-8 col-xl-7">

      <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-4 p-md-5 text-center">

          <h3 class="mb-4 text-primary">
            <i class="uil uil-heart-medical me-1"></i> Hasil Diagnosa Stunting
          </h3>

          <?php
          // Tentukan warna status
          $badge = 'success';
          $icon  = 'uil-check-circle';

          if ($status === 'STUNTING') {
              $badge = 'danger';
              $icon  = 'uil-times-circle';
          } elseif ($status === 'RISIKO') {
              $badge = 'warning';
              $icon  = 'uil-exclamation-triangle';
          }
          ?>

          <!-- STATUS -->
          <div class="mb-4">
            <span class="badge bg-<?= $badge ?> fs-16 px-4 py-2 rounded-pill">
              <i class="uil <?= $icon ?> me-1"></i>
              <?= $status ?>
            </span>
          </div>

          <!-- PROGRESS KEYAKINAN -->
          <div class="mb-4">
            <p class="mb-2 fw-semibold">Tingkat Keyakinan Sistem</p>
            <div class="progress" style="height: 20px;">
              <div class="progress-bar bg-<?= $badge ?>" 
                   role="progressbar" 
                   style="width: <?= $cf ?>%;">
                <?= $cf ?>%
              </div>
            </div>
          </div>

          <!-- RINGKASAN DATA -->
          <div class="text-start mb-4">
            <h5 class="text-primary mb-3">
              <i class="uil uil-user me-1"></i> Data Anak
            </h5>
            <table class="table table-sm table-borderless">
              <tr>
                <td>Umur</td>
                <td>: <?= $umur ?> bulan</td>
              </tr>
              <tr>
                <td>Jenis Kelamin</td>
                <td>: <?= $jk === 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
              </tr>
              <tr>
                <td>Tinggi Badan</td>
                <td>: <?= $tinggi ?> cm</td>
              </tr>
              <tr>
                <td>Berat Badan</td>
                <td>: <?= $berat ?> kg</td>
              </tr>
            </table>
          </div>

          <!-- REKOMENDASI -->
          <div class="alert alert-<?= $badge ?> text-start rounded-3">
            <strong>Kesimpulan & Saran:</strong><br>
            <?php
            if ($status === 'STUNTING') {
                echo "Anak terindikasi mengalami stunting. Disarankan segera melakukan pemeriksaan lanjutan, pendampingan gizi, serta pemantauan rutin di fasilitas kesehatan (Posyandu/Puskesmas).";
            } elseif ($status === 'RISIKO') {
                echo "Anak berisiko mengalami stunting. Perlu pemantauan pertumbuhan secara berkala, perbaikan pola makan, serta pemberian asupan gizi seimbang sesuai usia.";
            } else {
                echo "Pertumbuhan anak berada dalam kondisi normal. Tetap lanjutkan pemantauan tumbuh kembang dan pola makan bergizi seimbang.";
            }
            ?>
          </div>

          <!-- BUTTON -->
          <div class="d-grid mt-4">
            <a href="<?= BASE_URL ?>/cek-stunting" class="btn btn-outline-primary btn-lg rounded-pill">
              <i class="uil uil-arrow-left me-1"></i> Kembali ke Form
            </a>
          </div>

        </div>
      </div>

    </div>
  </div>
</div>


<?php
// include 'frontend/templates/footer.php';
