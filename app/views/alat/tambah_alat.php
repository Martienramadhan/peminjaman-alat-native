<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Alat</title>
    <link rel="stylesheet" href="Asset/CSS/style.css">
</head>

<body>
    <h1 class="mt-3">Tambah Alat</h1>
    <div class="">

        <form action="index.php?page=alat&method=save" method="POST">

            <label>Kode Alat</label>
            <input type="text" name="kode_alat" class="form-control" placeholder="Masukkan Kode Alat">


            <label>Nama Alat</label>
            <input type="text" name="nama_alat" class="form-control" placeholder="Masukkan Nama Alat">


            <div class="row g-0 align-items-center">
                <div class="col-1 pt-4"><button type="submit" class="btn btn-primary">Simpan</button></div>
                <div class="col-2 pt-4"><a href="index.php?page=alat" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </form>

    </div>


</body>

</html>