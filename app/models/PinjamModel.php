<?php
class PinjamModel{
    private $file = 'data/pinjam.json';

    public function getAll(){

        return json_decode(
            file_get_contents($this->file),
            true
        );
    }

    public function save($data)
    {

        $pinjam = $this->getAll();
        $pinjam[] = [
            "kode_peminjaman" => "p" . date("YmdHi"),
            "nama_peminjam" => $data['nama_peminjam'],
            "kode_alat" => $data['kode_alat'],
            "tanggal_pinjam" => date("d-m-Y"),
            "tanggal_kembali" => "",
            "status" => "Dipinjam"
        ];
        
        file_put_contents(
            $this->file,
            json_encode($pinjam, JSON_PRETTY_PRINT)
        );

        require_once 'app/models/AlatModel.php';
        $alat = new AlatModel();
        $alat->ubahStatus(
            $data["kode_alat"], "Dipinjam"
            );
    }

    public function getDipinjam()
    {
        require_once 'app/models/AlatModel.php';
        $alatModel = new AlatModel();

        $alat = $this->getAll();
        $hasil = [];
        foreach ($alat as $item) {
            if (isset($item['status']) && strtolower($item['status']) == 'dipinjam') {
                $alat = $alatModel->find($item['kode_alat']);
                $item['nama_alat'] = $alat ? $alat['nama_alat'] : '-';
                $hasil[] = $item;
            }

        }
        return $hasil;
    }

    public function kembali($data)
    {
        require_once "app/models/AlatModel.php";
        $alat = new AlatModel();

        $pinjam = $this->getAll();
        foreach ($pinjam as &$item) {
            if ($item['kode_peminjaman'] == $data && strtolower($item['status']) == 'dipinjam') {
                $item['status'] = "Dikembalikan";
                $item['tanggal_kembali'] = date("d-m-Y");

                $alat->ubahStatus($item['kode_alat'], "Tersedia");
                break;
            }
        }
        file_put_contents(
            $this->file,
            json_encode($pinjam, JSON_PRETTY_PRINT)
        );
    }

    public function getAllDenganNamaAlat()
    {
        $data = $this->getAll();
        require_once 'app/models/AlatModel.php';
        $alatModel = new AlatModel();
        $daftarAlat = $alatModel->getAll();

        foreach ($data as &$item){
            foreach ($daftarAlat as $alat){
                if ($item['kode_alat'] === $item['kode_alat']){
                    $item['nama_alat'] = $alat['nama_alat'];
                    break;
                }
            }   
        }
        return $data;
    }
}


?>