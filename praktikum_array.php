<?php
//ini cara pertama membuat array
$siswa = array("mars","manisha","sella","laksmi","micha","cica",34,true,0.5);

echo "siswa absen ke 2 adalah $siswa[1] <br>";


//ini cara kedua membuat array
$buah = ["mangga","jeruk","apple","pisang"];
echo "<pre>"; // untuk membuat tampilan array lebih rapi
print_r($buah);
echo "</pre>";

$buah[] = "durian"; // untuk menambahkan elemen ke dalam array
// array_push 
array_push($buah, "manggis", "alpukat");
echo "<pre>";
print_r($buah);
echo "<pre>";

//untuk menghapus menggunakan fungsi unset
unset($buah[5]);
echo "<pre>";//untuk membuat tampilan array lebih rapi
print_r($buah);
echo "</pre>";

//menambahkan elemen array ke yang paling awal
array_unshift($buah, "lengkeng");
echo "<pre>"; //untuk membuat tampilan lebih rapi
print_r($buah);
echo "</pre>";

sort($buah); //untuk membuat array secara escanding
echo "<pre>"; //untuk membuat tamilan lebih rapi
print_r($buah);//

//array multidimensi adalah array di dalamnya terdapat array lagi
$siswa = [
    ["Manisha", 15, "Bandung"],
    ["Zyan", 21,"Jakarta" ],
    ["EL", 89, "Surabaya"],
];
