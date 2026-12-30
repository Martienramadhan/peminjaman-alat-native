<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Alat</title>
</head>

<body>
    <h1 class="mt-3">Edit Alat</h1>

    <form action="index.php?page=alat&method=update" method="POST">

        <label>Kode Alat</label>
        <input type="text" name="kode_alat" class="form-control" value="<?= $alat['kode_alat'];?>" readonly>


        <label>Nama Alat</label>
        <input type="text" name="nama_alat" class="form-control" value="<?= $alat['nama_alat'];?>">


        <div class="row g-0 align-items-center">
            <div class="col-1 pt-4"><button type="submit" class="btn btn-primary">Simpan</button></div>
            <div class="col-2 pt-4"><a href="index.php?page=alat" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </form>

</body>

</html>