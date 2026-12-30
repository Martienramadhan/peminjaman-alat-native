<link rel="stylesheet" href="Asset/Vendor/bootstrap/css/bootstrap.min.css">
<h1 class="mt-3">Data Peminjaman Alat</h1>
<a href="index.php?page=pinjam&method=create"><button class="btn btn-primary mb-3">+ Tambah Peminjaman Alat</button></a>
<table class="table table-bordered">
    <tr class="text-center">
        <th>No</th>
        <th>Kode Peminjam</th>
        <th>Nama Peminjam</th>
        <th>Kode Alat</th>
        <th>Nama Alat</th>
        <th>Tanggal Pinjam</th>
        <th>Aksi</th>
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
            <td><a href="index.php?page=pinjam&method=kembali&kode_peminjaman=<?= $alat['kode_peminjaman'] ?>"
                    onclick="return confirm('Yakin Alatnya sudah dikembalikan?')">Dikembalikan</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>