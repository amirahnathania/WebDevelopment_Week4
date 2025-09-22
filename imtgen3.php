<?php
class imtgen3 { 
    protected $id, $nama, $nim, $spesialisai, $email, $foto;

    public function __construct($id = null, $nama = null, $nim = null, $spesialisai = null, $email = null, $foto = null, $ipk = null, $jenisBeasiswa = null) {
        $this->id = $id;
        $this->nama = $nama;
        $this->nim = $nim;
        $this->spesialisai = $spesialisai;
        $this->email = $email;
        $this->foto = $foto;
    }

    public function tampilkanData() {
    echo "ID: " . $this->id . "<br>";
    echo "Nama: " . $this->nama . "<br>";
    echo "NIM: " . $this->nim . "<br>";
    echo "Spesialisasi: " . $this->spesialisai . "<br>";
    echo "Email: " . $this->email . "<br>";
    echo "Foto: " . $this->foto . "<br>";
    }


    public function setId($id) {
        $this->id = $id;
    }
    public function getId() {
        return $this->id;
    }

    public function setNama($nama) {
        if (!is_string($nama)) {
            throw new Exception("Nama harus berupa string.");
        }
        $this->nama = $nama;
    }
    public function getNama() {
        return $this->nama;
    }

    public function setNim($nim) {
        $this->nim = $nim;
    }
    public function getNim() {
        return $this->nim;
    }

    public function setSpesialisai($spesialisai) {
        $this->spesialisai = $spesialisai;
    }
    public function getSpesialisai() {
        return $this->spesialisai;
    }

    public function setEmail($email) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Email tidak valid.");
        }
        $this->email = $email;
    }
    public function getEmail() {
        return $this->email;
    }

    public function setFoto($foto) {
        $this->foto = $foto;
    }
    public function getFoto() {
        return $this->foto; 
    }

    

}