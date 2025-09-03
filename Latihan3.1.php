<?php
class Barangharian {
    var $namaBarang;
    var $hargaBarang;
    var $jumlahBarang;

    function hitungTotalPembayaran() {
        $total = $this-> harga * $this-> jumlahBarang;
        return $total;
    }

    function statusPembayaran() {
        $total = $this-> hitungTotalPembayaran();
        if ($total > 50000) {
            return $status = "Mahal";
        } else {
            return $status = "Murah";
        }
    }
}

$barang1 = new Barangharian();
$barang1 -> namaBarang = "Mie Instan";
$barang1 -> harga = 15000;
$barang1 -> jumlahBarang = 3;

$barang2 = new Barangharian();
$barang2 -> namaBarang = "Kopi";
$barang2 -> harga = 3000;
$barang2 -> jumlahBarang = 2;

$barang3 = new Barangharian();
$barang3 -> namaBarang = "Air Mineral";
$barang3 -> harga = 5000;
$barang3 -> jumlahBarang = 2;

echo $barang1 -> namaBarang; echo "<br>";
echo $barang1 -> harga; echo "<br>";
echo $barang1 -> jumlahBarang; echo "<br>";
echo $barang1 -> hitungTotalPembayaran(); echo "<br>";
echo $barang1 -> statusPembayaran(); echo "<br><br>";

echo $barang2 -> namaBarang; echo "<br>";
echo $barang2 -> harga; echo "<br>";
echo $barang2 -> jumlahBarang; echo "<br>";
echo $barang2 -> hitungTotalPembayaran(); echo "<br>";
echo $barang2 -> statusPembayaran(); echo "<br><br>";

echo $barang3 -> namaBarang; echo "<br>";
echo $barang3 -> harga; echo "<br>";
echo $barang3 -> jumlahBarang; echo "<br>";
echo $barang3 -> hitungTotalPembayaran(); echo "<br>";
echo $barang3 -> statusPembayaran(); echo "<br><br>";

?>