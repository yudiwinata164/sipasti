<section class="wrapper">
  <div class="container py-14 py-md-10">
    <div class="row justify-content-center">
      <div class="col-lg-12 col-xl-10">

        <div class="card shadow-lg border-0 rounded-4">
          <div class="card-body p-4 p-md-5">

            <form method="post" action="<?= BASE_URL ?>/diagnosa">

              <!-- DATA ANAK -->
              <div class="mb-4">
                <h4 class="mb-3 text-primary">
                  <i class="uil uil-user-circle me-1"></i> Data Anak
                </h4>

                <div class="row">
                  <div class="col-md-6">
                    <div class="form-floating mb-3">
                      <input id="umur" type="number" name="umur" class="form-control" required placeholder="Umur">
                      <label for="umur">Umur (bulan)</label>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-floating mb-3">
                      <select class="form-select" name="jk" required>
                        <option disabled selected>Jenis Kelamin</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                      </select>
                      <label>Jenis Kelamin</label>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-floating mb-3">
                      <input id="tinggi" type="number" step="0.1" name="tinggi" class="form-control" required placeholder="Tinggi">
                      <label for="tinggi">Tinggi Badan (cm)</label>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-floating mb-3">
                      <input id="berat" type="number" step="0.1" name="berat" class="form-control" required placeholder="Berat">
                      <label for="berat">Berat Badan (kg)</label>
                    </div>
                  </div>
                </div>
              </div>

              <hr class="my-4">

              <!-- GEJALA -->
              <div class="mb-4">
                <h4 class="mb-3 text-primary">
                  <i class="uil uil-notes me-1"></i> Gejala Tambahan
                </h4>

                <div class="row">
                  <?php
                  $gejala = [
                    'F2'=>'Pertumbuhan melambat',
                    'F3'=>'Wajah tampak lebih muda',
                    'F4'=>'Gigi terlambat tumbuh',
                    'F6'=>'Berat badan menurun',
                    'F7'=>'Sering sakit',
                    'F8'=>'Sulit fokus',
                    'F9'=>'Pendiam',
                    'F10'=>'Motorik lambat',
                    'F11'=>'Telat menarche',
                    'F12'=>'Asupan gizi kurang',
                    'F13'=>'Riwayat BBLR',
                    'F14'=>'Infeksi berulang',
                    'F15'=>'Sanitasi buruk'
                  ];

                  foreach ($gejala as $k=>$v):
                  ?>
                  <div class="col-md-6 mb-2">
                    <div class="form-check p-3 border rounded-3 bg-light">
                      <input class="form-check-input" type="checkbox" name="facts[]" value="<?= $k ?>" id="<?= $k ?>">
                      <label class="form-check-label ms-1" for="<?= $k ?>">
                        <?= $v ?>
                      </label>
                    </div>
                  </div>
                  <?php endforeach; ?>
                </div>
              </div>

              <!-- BUTTON -->
              <div class="d-grid">
                <button class="btn btn-primary btn-lg rounded-pill">
                  <i class="uil uil-search me-1"></i> Proses Diagnosa
                </button>
              </div>

            </form>

          </div>
        </div>

      </div>
    </div>
  </div>
</section>

