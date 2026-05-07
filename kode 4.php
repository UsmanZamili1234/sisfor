<?php
class Mahasiswa {
    public $nama;
    public $nim;

    public function __construct($nama, $nim) {
        $this->nama = $nama;
        $this->nim = $nim;
    }

    public function tampilkanData() {
        return "Nama: $this->nama, NIM: $this->nim";
    }
}

$mhs1 = new Mahasiswa("Melda", "12345");
echo $mhs1->tampilkanData();
?>