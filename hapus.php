<?php
require "koneksi.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM tamu WHERE id = $id";
    $query = $koneksi->query($sql);

    if ($query) {
        header("Location: index.php");
        exit();
    } else {
        echo "Gagal menghapus data!";
    }
} else {
    echo "ID tidak ditemukan!";
}
?>
