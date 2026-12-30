<?php
require_once 'app/models/AlatModel.php';
require_once 'app/models/PinjamModel.php';

class PinjamController{

    public function index(){
        $model = new PinjamModel();
        $data = $model->getDipinjam();
        $content = 'app/views/pinjam/data_peminjaman.php';
        require_once 'app/views/Layout/layout.php';
    }

    public function create(){
        $model = new AlatModel();
        $data = $model->getTersedia();
        $content = 'app/views/pinjam/tambah_pinjam.php';
        require_once 'app/views/Layout/layout.php';
    }

    public function save(){
        // Validasi kolom kosong
        if (empty($_POST['nama_peminjam']) || empty($_POST['kode_alat'])) {
            header("Location:index.php?page=pinjam&method=create");
            exit;
        }

        $model = new PinjamModel();
        $model->save($_POST);
        header("Location:index.php?page=pinjam");
        exit;
    }
    
    public function kembali()
    {
        $model = new PinjamModel();
        $model->kembali($_GET['kode_peminjaman']);
        header("Location:index.php?page=pinjam");
        exit;
    }

}
?>