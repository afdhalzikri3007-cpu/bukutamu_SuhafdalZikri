<?php
//include | require | include_once | require_once
require_once 'koneksi.php';

// Insert processing
if (isset($_POST['submit'])) {
    $nama     = isset($_POST['nama']) ? trim($_POST['nama']) : '';
    $email    = isset($_POST['email']) ? trim($_POST['email']) : '';
    $komentar = isset($_POST['komentar']) ? trim($_POST['komentar']) : '';

    // Very basic validation
    if (empty($nama) || empty($email) || empty($komentar)) {
        echo 'Semua field wajib diisi.';
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo 'Format email tidak valid.';
        exit;
    }

    // Prepared statement to prevent SQL injection
    $stmt = $koneksi->prepare("INSERT INTO tamu (nama, email, komentar) VALUES (?, ?, ?)");
    $stmt->bind_param('sss', $nama, $email, $komentar);
    $exec = $stmt->execute();
    $stmt->close();

    if ($exec) {
        header('Location: index.php');
        exit; // stop script after redirect
    } else {
        echo 'Gagal menyimpan data: ' . htmlspecialchars($koneksi->error);
        exit;
    }
}

// Delete processing (called from link with aksi=hapus)
if (isset($_GET['aksi']) && $_GET['aksi'] === 'hapus') {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if ($id <= 0) {
        echo 'ID tidak valid.';
        exit;
    }

    $stmt = $koneksi->prepare('DELETE FROM tamu WHERE id = ?');
    $stmt->bind_param('i', $id);
    $exec = $stmt->execute();
    $stmt->close();

    if ($exec) {
        header('Location: index.php');
        exit;
    } else {
        echo 'Gagal menghapus data: ' . htmlspecialchars($koneksi->error);
        exit;
    }
}
?>