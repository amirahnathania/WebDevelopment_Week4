<?php

require_once "imtgen3.php";

class Kelas {
    protected $ruangKelas;
    protected imtgen3 $mahasiswa;

    public function __construct($ruangKelas = null, imtgen3 $mahasiswa = null) {
        $this->ruangKelas = $ruangKelas;
        $this->mahasiswa = $mahasiswa;
    }

    public function setRuangKelas($ruangKelas) {
        $this->ruangKelas = $ruangKelas;
    }
    public function getRuangKelas() {
        return $this->ruangKelas;
    }

    public function setMahasiswa(imtgen3 $imtgen3) {
        $this->mahasiswa = $imtgen3;
    }
    public function getMahasiswa(){
        return $this->mahasiswa;
    }

    public function tampilkanData() {
        echo "Nama: ". $this->mahasiswa->tampilkanData() . "<br>";
        echo "Kelas: ". $this->ruangKelas . "<br><hr>";
    }
}