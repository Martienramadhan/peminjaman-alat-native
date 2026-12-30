<?php

require_once 'app/models/AlatModel.php';

class AlatController
{

    public function index()
    {
        $model = new AlatModel();

        $data = $model->getAll();

        $content = 'app/views/alat/data_alat.php';

        require_once 'app/views/Layout/layout.php';
    }

    public function create()
    {
        $content = 'app/views/alat/tambah_alat.php';

        require_once 'app/views/Layout/layout.php';
    }

    public function save()
    {
        // Validasi kolom kosong
        if (empty($_POST['kode_alat']) || empty($_POST['nama_alat'])) {
            header("Location:index.php?page=alat&method=create");
            exit;
        }

        $model = new AlatModel();

        // Cek kode duplikat
        if ($model->find($_POST['kode_alat'])) {
            header("Location:index.php?page=alat&method=create");
            exit;
        }

        $model->save($_POST);

        header("Location:index.php?page=alat");
        exit;
    }

    public function delete()
    {
        $model = new AlatModel();
        $model->delete($_GET['kode_alat']);

        header("Location:index.php?page=alat");
        exit;
    }

    public function update()
    {
        $model = new AlatModel();

        $model->update($_POST);
        
        header("Location:index.php?page=alat");
        exit;
    }

    public function edit()
    {
        $model = new AlatModel();
        
        $alat = $model->find($_GET['kode_alat']);

        $content = 'app/views/alat/edit_alat.php';

        require_once 'app/views/Layout/layout.php';
    }
}
?>