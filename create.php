<?php
if (!defined('IN_INDEX')) {
  $title = 'Input Buku Tamu';
  require_once 'header.php';
  echo '<div class="container py-5">';
}
?>
    <div class="row justify-content-center">
      <div class="col-md-6">

        <div class="card shadow-lg border-0 rounded-4">
          <div class="card-header bg-primary text-white text-center rounded-top-4">
            <h4 class="mb-0">Form Buku Tamu</h4>
          </div>

          <div class="card-body">
            <form action="proses.php" method="post">
              
              <div class="mb-3">
                <label for="nama" class="form-label fw-semibold">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama Anda" required>
              </div>

              <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="contoh: nama@gmail.com" required>
              </div>

              <div class="mb-3">
                <label for="komentar" class="form-label fw-semibold">Komentar</label>
                <textarea class="form-control" id="komentar" name="komentar" rows="3" placeholder="Tulis komentar Anda..." required></textarea>
              </div>

              <div class="d-flex justify-content-between">
                <button type="reset" class="btn btn-secondary">
                  <i class="bi bi-arrow-counterclockwise"></i> Reset
                </button>
                <button type="submit" name="submit" class="btn btn-success">
                  <i class="bi bi-send-fill"></i> Submit
                 
                </button>
              </div>

            </form>
          </div>
        </div>

      </div>
    </div>

<?php
if (!defined('IN_INDEX')) {
  echo '  </div>'; // close container
  require_once 'footer.php';
}
?>
