<?php
$nama_produk = "Es Kopi Susu";
$harga_satuan = 18000;
$jumlah_beli = 5;
$diskonpersen = 0.1;
$tersedia = true;
$varian_rasa = array("Gula Aren", "Vanilla", "Caramel");


$subtotal = $harga_satuan * $jumlah_beli;
$potongan = $subtotal * $diskonpersen;
$totalbayar = $subtotal - $potongan;


echo "<h3>Ringkasan Transaksi</h3>";
echo "Nama Produk : $nama_produk <br>";
echo "Varian Rasa : $varian_rasa[0], $varian_rasa[1], $varian_rasa[2] <br>";
echo "Tersedia : " . ($tersedia ? "Ya" : "Tidak") . "<br>";
echo "Harga Satuan : Rp " . number_format($harga_satuan, 0, ",", ".") . "<br>";
echo "Jumlah Beli : $jumlah_beli <br>";
echo "Subtotal : Rp " . number_format($subtotal, 0, ",", ".") . "<br>";
echo "Potongan : Rp " . number_format($potongan, 0, ",", ".") . "<br>";
echo "Total Bayar : Rp " . number_format($totalbayar, 0, ",", ".") . "<br>";


echo "<h3>Tipe Data</h3>";
var_dump($nama_produk);
echo "<br>";
var_dump($harga_satuan);
echo "<br>";
var_dump($jumlah_beli);
echo "<br>";
var_dump($diskonpersen);
echo "<br>";
var_dump($tersedia);
echo "<br>";
var_dump($varian_rasa);
?>