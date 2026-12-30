<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Peminjaman</title>
    <link rel="stylesheet" href="Asset/CSS/style.css">
</head>

<body>
    <h1 class="mt-3">Tambah Peminjaman Alat</h1>
    <div class="">

        <form action="index.php?page=pinjam&method=save" method="POST">

            <label>Nama Peminjam</label>
            <input type="text" name="nama_peminjam" class="form-control" placeholder="Masukkan Nama Peminjam">


            <label>Pilih Alat</label>
            <select class="form-control" name="kode_alat">
                <option value="">Pilih Alat</option>
                <?php foreach ($data as $alat): ?>
                <option value="<?= $alat['kode_alat'] ?>">
                    <?= $alat['kode_alat'] ?> - 
                    <?= $alat['nama_alat'] ?>
                </option>
                <?php endforeach; ?>
            </select>

            <div class="row g-0 align-items-center">
                <div class="col-1 pt-4"><button type="submit" class="btn btn-primary">Simpan</button></div>
                <div class="col-2 pt-4"><a href="index.php?page=pinjam" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </form>

    </div>


</body>

</html>