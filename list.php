<?php
if (!defined('IN_INDEX')) {
    $title = 'List Data Buku Tamu';
    require_once 'header.php';
    echo '<div class="container mt-5 shadow-lg p-4 mb-5 bg-body-tertiary rounded-4">';
}
?>

<h2 class="mb-4 text-center">List Data Buku Tamu</h2>


    <div class="table-responsive rounded-4 overflow-hidden shadow-sm">
        <table class="table table-bordered table-striped table-hover align-middle mb-0">
            <thead class="table-dark text-center">
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Email</th>
                    <th scope="col">Komentar</th>
                    <th scope="col">Tanggal</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
<?php
require 'koneksi.php';
$tampil = $koneksi->query("SELECT * FROM tamu ORDER BY id DESC");
$no = 1;

$data = $tampil->fetch_all(MYSQLI_ASSOC);

foreach ($data as $row): ?>
    <tr>
        <th scope="row" class="text-center"><?= $no++; ?></th>
        <td><?= htmlspecialchars($row['nama']); ?></td>
        <td><?= htmlspecialchars($row['email']); ?></td>
        <td><?= htmlspecialchars($row['komentar']); ?></td>
        <td><?= htmlspecialchars($row['date_created']); ?></td>
            <td class="text-center">
            <a href="index.php?p=edit&id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
            <a href="proses.php?id=<?= $row['id']; ?>&aksi=hapus" class="btn btn-sm btn-danger" onclick="return confirm('Yakin menghapus data ini?');">Hapus</a>
        </td>
    </tr>
<?php endforeach; ?>
</tbody>
        </table>
    </div>

    <div class="text-center mt-4">
        <a href="index.php?p=create" class="btn btn-primary">Isi Buku Tamu</a>
    </div>
<?php
if (!defined('IN_INDEX')) {
    echo '</div>'; // close container printed above
    require_once 'footer.php';
}
?>