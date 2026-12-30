<?php
require_once 'app/models/AlatModel.php';

class DashboardController
{
    public function index() {
     
        $model = new AlatModel();

        $jumlahAlat = $model->getJumlah();
        $jumlahTersedia = $model->getJumlahTersedia();
        $jumlahDipinjam = $model->getJumlahDipinjam();

        $content = 'app/views/dashboard/dashboard.php';

        require_once 'app/views/layout/layout.php';

    }
}
?>