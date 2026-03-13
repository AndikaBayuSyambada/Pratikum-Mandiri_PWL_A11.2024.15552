<?php
    include "Mahasiswa.php";

    $mahasiswaTI = new Mahasiswa();
    $mahasiswaTI->setData('A11.2000.00001', 'Fulan', 'Teknik Informatika');
    
    print_r($mahasiswaTI->getData());

    echo "<br><br>";

    $mahasiswaSI = new Mahasiswa();
    $mahasiswaSI->setData('A12.2000.00001', 'Junior', 'Sistem Informasi');

    echo "<b>Data Mahasiswa:</b><br>";
    $mahasiswaTI->tampilData();
    $mahasiswaSI->tampilData();
?>