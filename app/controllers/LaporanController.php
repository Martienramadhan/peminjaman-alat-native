<?php
require_once 'app/models/PinjamModel.php';

class LaporanController
{
    public function index()
    {
        $model = new PinjamModel();
        $data = $model->getAllDenganNamaAlat();
        $content = 'app/views/laporan/laporan.php';
        require_once 'app/views/layout/layout.php';
    }
}
?>