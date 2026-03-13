<?php
include "Mahasiswa.php";
include "Matakuliah.php";

$mahasiswa_1 = new Mahasiswa();
$matkul_1 = new Matakuliah();
$matkul_2 = new Matakuliah();

$matkul_1->setData ("A11.12345", "Pemrograman Berbasis Web");
$matkul_2->setData ("A11.12346", "Pemrograman Web Lanjut");

$mahasiswa_1->setData("A11.2024.15552", "Andika Bayu Syambada", [$matkul_1, $matkul_2], "2006-10-22");

echo "<pre>";
echo "Umur dihitung dengan method/function: <br>";
print_r($mahasiswa_1->getData()[4]);
echo "<br><br>";
echo "Nilai umur diberi secara langsung: <br>";
$mahasiswa_1->umur = 100;
print_r($mahasiswa_1->umur);
echo "</pre>";

?>