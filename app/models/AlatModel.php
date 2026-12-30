<?php
class AlatModel
{
    private $file = 'data/alat.json';


    // Mengambil semua data alat
    public function getAll()
    {

        return json_decode(
            file_get_contents($this->file),
            true
        );
    }

    // Mengambil alat yang tersedia saja
    public function getTersedia()
    {
        $alat = $this->getAll();
        $hasil = [];
        foreach ($alat as $item) {
            if (isset($item['status']) && strtolower($item['status']) == 'tersedia') {
                $hasil[] = $item;
            }
        }
        return $hasil;
    }


    // Menghitung jumlah alat
    public function getJumlah()
    {
        return count($this->getAll());
    }


    // Menghitung jumlah alat yang tersedia
    public function getJumlahTersedia()
    {
        return count($this->getTersedia());
    }


    // Menghitung jumlah alat yang dipinjam
    public function getJumlahDipinjam()
    {
        $alat = $this->getAll();
        $jumlah = 0;
        foreach ($alat as $item) {
            if (isset($item['status']) && strtolower($item['status']) == 'dipinjam') {
                $jumlah++;
            }
        }
        return $jumlah;
    }


    // Menambah data alat
    public function save($data)
    {
        $alat = $this->getAll();


        $alat[] = [
            "kode_alat" => $data['kode_alat'],
            "nama_alat" => $data['nama_alat'],
            "status" => "tersedia"
        ];


        file_put_contents(
            $this->file,
            json_encode($alat, JSON_PRETTY_PRINT)
        );
    }


    // Mencari alat berdasarkan kode
    public function find($kode_alat)
    {


        $data = $this->getAll();
        foreach ($data as $alat) {
            if ($alat['kode_alat'] == $kode_alat) {
                return $alat;
            }
        }
        return false;
    }


    // Mengubah data alat
    public function update($data)
    {


        $alat = $this->getAll();
        foreach ($alat as &$item) {
            if ($item['kode_alat'] == $data['kode_alat']) {
                $item['nama_alat'] = $data['nama_alat'];
                break;
            }
        }
        file_put_contents(
            $this->file,
            json_encode($alat, JSON_PRETTY_PRINT)
        );
    }

    // Menghapus data alat
    public function delete($kode_alat)
    {
        $alat = $this->getAll();
        $hasil = [];

        foreach ($alat as $item) {
            if ($item['kode_alat'] != $kode_alat) {
                $hasil[] = $item;
            }
        }

        file_put_contents(
            $this->file,
            json_encode($hasil, JSON_PRETTY_PRINT)
        );
    }

    public function ubahStatus($kode_alat, $status)
    {
        $alat = $this->getAll();

        foreach($alat as &$item) {
            if ($item['kode_alat'] == $kode_alat) {
                $item['status'] = $status;
                break;
            }
        }

        file_put_contents(
            $this->file,
            json_encode($alat, JSON_PRETTY_PRINT)
        );
    }
}
