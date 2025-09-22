<?php
require_once "imtgen3.php";
require_once "beasiswa.php";
require_once "ruangKelas.php";

// langsung menggunakan constructor
$mhs1 = new beasiswa(1, "Thania", "0806022410024", "IMT", "snathania03@student.ciputra.ac.id", "Thania.jpg", 3.8, "Gold");

// diisi lewat setter
$mhs2 = new beasiswa();
$mhs2->setId(2);
$mhs2->setNama("Arsya");
$mhs2->setNim("0806022410012");
$mhs2->setSpesialisai("IMT");
$mhs2->setEmail("aaulia@student.ciputra.ac.id");
$mhs2->setFoto("Arsya.jpeg");
$mhs2->setIpk(3.9);
$mhs2->setJenisBeasiswa("Ruby");

// masukkan ke kelas
$kelas1 = new Kelas("605", $mhs1);
$kelas2 = new Kelas("606", $mhs2);

// tampilkan
$kelas1->tampilkanData();
$kelas2->tampilkanData();
