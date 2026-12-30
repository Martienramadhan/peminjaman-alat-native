<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Asset/Vendor/bootstrap/css/bootstrap.min.css">
    <title>Data Alat</title>
</head>

<body>
    <h1 class="mt-3">Data Alat</h1>
    <a href="index.php?page=alat&method=create"><button class="btn btn-primary mb-3">Tambah Alat</button></a>
    <table class="table table-bordered">
        <tr class="text-center">
            <th>No</th>
            <th>Kode</th>
            <th>Nama Alat</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1 ?>
        <?php foreach ($data as $alat): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $alat['kode_alat']; ?></td>
                <td><?= $alat['nama_alat']; ?></td>
                <td><?= $alat['status']; ?></td>
                <td><a href="index.php?page=alat&method=edit&kode_alat=<?= $alat['kode_alat']; ?>">edit</a> |
                    <a href="index.php?page=alat&method=delete&kode_alat=<?= $alat['kode_alat']; ?>"
                        onclick="return cekHapus('<?= $alat['status']; ?>')">hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    <script>
        function cekHapus(status) {
            if (status.toLowerCase() === 'dipinjam') {
                alert('Data alat tidak bisa dihapus karena sedang dipinjam');
                return false;
            }
            return confirm('Yakin ingin menghapus data alat ini?');
        }
    </script>
</body>

</html>