<?php 
include "Mahasiswa.php"; 
include "Matakuliah.php";
include "MahasiswaTransfer.php";


$matkul_1 = new Matakuliah();
$matkul_2 = new Matakuliah();

$daftar_nilai = [
    "1" => ["sks" => 2, "nilai" => "A"],
    "2" => ["sks" => 3, "nilai" => "B"],
    "3" => ["sks" => 2, "nilai" => "C"],
];

$mahasiswa_1 = new MahasiswaTransfer($daftar_nilai);

$matkul_1->setData("A11.12345", "Pemograman Berbasis Web");
$matkul_2->setData("A11.12347", "Pemograman Berbasis Web Lanjut");

$mahasiswa_1->setData("A11.2024.15552", "Andika Bayu Syambada", [$matkul_1, $matkul_2], "2006-10-22");

echo "<pre>";
print_r($mahasiswa_1->getData());
echo "</pre>";

?>