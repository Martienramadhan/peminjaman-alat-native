<a href="index.php?page=laporan"
    class="text-white text-decoration-none">
</a>

<link rel="stylesheet" href="Asset/Vendor/bootstrap/css/bootstrap.min.css">
<h1 class="mt-3">Laporan Riwayat Peminjaman Alat</h1>
<table class="table table-bordered">
    <tr class="text-center">
        <th>No</th>
        <th>Kode Peminjam</th>
        <th>Nama Peminjam</th>
        <th>Kode Alat</th>
        <th>Nama Alat</th>
        <th>Tanggal Pinjam</th>
        <th>Tanggal Kembali</th>
        <th>Status</th>
    </tr>
    <?php $no = 1 ?>
    <?php foreach ($data as $alat): ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $alat['kode_peminjaman']; ?></td>
            <td><?= $alat['nama_peminjam']; ?></td>
            <td><?= $alat['kode_alat']; ?></td>
            <td><?= $alat['nama_alat']; ?></td>
            <td><?= $alat['tanggal_pinjam']; ?></td>
            <td><?= $alat['tanggal_kembali']; ?></td>
            <td><?= $alat['status']; ?></td>
        </tr>
    <?php endforeach; ?>
</table>