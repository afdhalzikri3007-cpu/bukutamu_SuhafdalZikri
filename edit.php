<?php
require_once 'koneksi.php';

if (isset($_POST['submit'])) {
  $id       = isset($_POST['id']) ? intval($_POST['id']) : 0;
  $nama     = isset($_POST['nama']) ? trim($_POST['nama']) : '';
  $email    = isset($_POST['email']) ? trim($_POST['email']) : '';
  $komentar = isset($_POST['komentar']) ? trim($_POST['komentar']) : '';

  if ($id <= 0 || empty($nama) || empty($email) || empty($komentar)) {
    echo 'Data tidak lengkap atau ID tidak valid.';
    exit();
  }

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo 'Format email tidak valid.';
    exit();
  }

  // Prepared statement for update
  $stmt = $koneksi->prepare('UPDATE tamu SET nama = ?, email = ?, komentar = ? WHERE id = ?');
  $stmt->bind_param('sssi', $nama, $email, $komentar, $id);
  $exec = $stmt->execute();
  $stmt->close();

  if ($exec) {
    header('Location: index.php');
    exit();
  } else {
    echo 'Gagal mengupdate data: ' . htmlspecialchars($koneksi->error);
    exit();
  }
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$stmt = $koneksi->prepare('SELECT * FROM tamu WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if (!$data) {
  echo "Data tidak ditemukan!";
  exit();
}

if (!defined('IN_INDEX')) {
  $title = 'Edit Data Buku Tamu';
  require_once 'header.php';
  echo '<div class="container py-5">';
}
?>
  <div class="row justify-content-center">
    <div class="col-lg-6">

      <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body p-4">

          <h3 class="fw-bold mb-4 text-center">Edit Data Buku Tamu</h3>

          <form action="" method="POST">

            <input type="hidden" name="id" value="<?= htmlspecialchars($data['id']); ?>">

            <div class="mb-3">
              <label class="form-label fw-semibold">Nama</label>
              <input type="text" name="nama" class="form-control form-control-lg"
                value="<?= htmlspecialchars($data['nama']); ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold">Email</label>
              <input type="email" name="email" class="form-control form-control-lg"
                value="<?= htmlspecialchars($data['email']); ?>" required>
            </div>

            <div class="mb-4">
              <label class="form-label fw-semibold">Komentar</label>
              <textarea name="komentar" class="form-control form-control-lg" rows="4" required><?= htmlspecialchars($data['komentar']); ?></textarea>
            </div>

            <div class="d-flex justify-content-between">
              <a href="index.php" class="btn btn-secondary btn-lg px-4">Batal</a>
              
              <button type="submit" name="submit" class="btn btn-primary btn-lg px-4">Update
              <i class="bi bi-arrow-clockwise"></i>
              </button>
             
            </div>

          </form>

        </div>
      </div>

    </div>
  </div>
<?php
if (!defined('IN_INDEX')) {
  echo '</div>'; // close container from earlier
  require_once 'footer.php';
}
?>
