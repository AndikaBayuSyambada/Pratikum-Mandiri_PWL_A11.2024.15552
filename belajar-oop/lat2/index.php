<?php
include "Mahasiswa.php";
include "Matakuliah.php";

$mahasiswa_1 = new Mahasiswa();
$matkul_1 = new Matakuliah();
$matkul_2 = new Matakuliah();

$matkul_1->setData ("A11.12345", "Pemrograman Berbasis Web");
$matkul_2->setData ("A11.12346", "Pemrograman Web Lanjut");

$mahasiswa_1->setData("A11.2024.15552", "Andika Bayu Syambada", [$matkul_1, $matkul_2]);

echo "<pre>";
print_r($mahasiswa_1);
print_r($mahasiswa_1->nama);
print_r($mahasiswa_1->nim);
echo "</pre>";

?>