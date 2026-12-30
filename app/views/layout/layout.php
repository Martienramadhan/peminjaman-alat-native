<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Peminjaman Alat</title>

    <link rel="stylesheet" href="asset/vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="asset/css/style.css">
</head>

<body class="m-0 p-0">
    <div class="container-fluid min-vh-100 d-flex flex-column p-0">
        <div class="row g-0 align-items-center"
            style="height: 53px; background-color: #40c2f9; padding-left: 21px; padding-right: 21px;">
            <div class="col-8">
                <h1 class="title-navbar-layout mb-0">Aplikasi Peminjaman Alat</h1>
            </div>

            <div class="col-4 text-end">
                <a href="index.php?page=login&method=logout" class="btn-logout">Keluar</a>
            </div>
        </div>

        <div class="row g-0 flex-grow-1">
            <aside class="col-2" style="background-color: #5985ec;">
                <ul class="pt-3" style="list-style-type: none;">
                    <li><a class="sidebar-menus" href="index.php?page=dashboard">Dashboard</a></li>
                    <li><a class="sidebar-menus" href="index.php?page=alat">Data Alat</a></li>
                    <li><a class="sidebar-menus" href="index.php?page=pinjam">Peminjaman</a></li>
                    <li><a class="sidebar-menus" href="index.php?page=laporan">Laporan</a></li>
                </ul>
            </aside>

            <main class="col-10" style="background-color: #e9e7e2; padding: 25px;">
                <?php require_once $content; ?>
            </main>
        </div>
    </div>
</body>

</html>