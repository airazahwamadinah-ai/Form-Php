<?php
// tabungan.php
    $saldo = $_POST['saldo'];
    $bunga = $_POST['bunga'];
    $adm = $_POST['adm'];

    // Hitung saldo akhir
    $saldoAkhir = $saldo + ($saldo * $bunga / 100) - $adm;

   echo "Saldo Awal : ".$saldo."<br>" ;
   echo "Besar Bunga Perbulan : ".$bunga. "%"."<br>" ;
   echo "Biaya Administrasi : ".$adm."<br>" ;
   echo "Saldo Akhir Adalah : " .$saldoAkhir;

   ?>
   