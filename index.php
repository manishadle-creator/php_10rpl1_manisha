<?php


$namaToko="Toko Gitar Manisha";
$lokasiToko="JL Giriharja no 37";
$namaKasir="Manisha";
$tanggalTransaksi="10 April 2026";
$nomorTransaksi="TRX001";


$namaProduk1="Gitar Ibanez";
$hargaProduk1=3000000;
$jumlahProduk1=100;


$namaProduk2="Gitar Cowboy Akustik";
$hargaProduk2=900000;
$jumlahProduk2=250;


$namaProduk3="Gitar Sayur";
$hargaProduk3=100000;
$jumlahProduk3=1945;

$namaProduk4="Gitar Les Paul";
$hargaProduk4=200000;
$jumlahProduk4=455;

$namaProduk5="Gitar Yamaha";
$hargaProduk5=200000;
$jumlahProduk5=600;

$namaProduk6="Gitar Maniest";
$hargaProduk6=800000;
$jumalahProduk6=70;

$totalProduk1=$hargaProduk1*$jumlahProduk1;
$totalProduk2=$hargaProduk2*$jumlahProduk2;
$totalProduk3=$hargaProduk3*$jumlahProduk3;
$totalProduk4=$hargaProduk4*$jumlahProduk4;
$totalProduk5=$hargaProduk5*$jumlahProduk5;
$totalProduk6=$hargaProduk6*$jumlahProduk6;



$totalBelanja=$totalProduk1+$totalProduk2+$totalProduk3+$totalProduk4+$totalProduk5+$totalProduk6;





$diskon=10000;
$pajakPersen=11;
$biayaPlastik=5000;


$pajak=($totalBelanja*$pajakPersen) / 100;
$setelahDiskon=$totalBelanja-$diskon;
$totalAkhir=$setelahDiskon+$pajak+$biayaPlastik;


echo "<h2>$namaToko </h2>";
echo "Lokasi: $lokasiToko <hr>";
echo "Tanggal: $tanggalTransaksi <br>";
echo "No Transaksi: $NomorTransaksi <br>";
echo "<hr>";



echo "$namaProduk1  ($jumlahProduk1 x $hargaProduk1) = Rp $totalProduk1 <br>";
echo "$namaProduk2  ($jumlahProduk2 x $hargaProduk2) = Rp $totalProduk2 <br>";
echo "$namaProduk3  ($jumlahProduk3 x $hargaProduk3) = Rp $totalProduk3 <br>";
echo "$namaProduk4  ($jumlahProduk4 x $hargaProduk4) = Rp $totalProduk4 <br>";
echo "$namaProduk5  ($jumlahProduk5 x $hargaProduk5) = Rp $totalProduk5 <br>";
echo "$namaProduk6  ($jumlahProduk6 x $hargaProduk6) = Rp $totalProduk6";



echo "<hr>";
echo "Total Belanja: Rp $totalBelanja <br>";
echo "Diskon: Rp $diskon <br>";
echo "Pajak (11%): Rp $pajak <br>";
echo "Biaya Plastik: Rp $biayaPlastik <br>";
echo "<strong>TotalAkhir</strong>";

?>
