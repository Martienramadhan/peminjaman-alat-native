<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Peminjaman Alat</title>

    <link rel="stylesheet" href="Asset/Vendor/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="Asset/CSS/style.css">

</head>

<body class="body-login">
    <div class="container">
        <div class="row justify-content-center">
            <div class="card login-card">

                <div class="card-body">
                    <h3 class="text-center">Sistem Peminjaman Alat</h3>
                    <p class="text-center">Login Admin</p>

                    <?php if (isset($pesan)) : ?>
                    <div class="alert alert-danger" role="alert">
                        <?= $pesan; ?>
                    </div>
                    <?php endif;?>

                    <form action="index.php?page=login&method=login" method="POST">

                        <label>Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username"
                            required>


                        <label>Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password"
                            required>


                        <div class="d-grid p-4">
                            <button type="submit" class="btn btn-primary">Masuk</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootsrap -->
    <script src="Asset/Vendor/sweetalert2/sweetalert2.all.min.js"></script>

    <?php if(isset($_SESSION['error'])): ?>
    <script>
    Swal.fire({
        icon: 'error',
        title: 'Login Gagal',
        text: '<?= $_SESSION['error']; ?>'
    });
    </script>
    <?php unset($_SESSION['error']); endif; ?>

</body>

</html>