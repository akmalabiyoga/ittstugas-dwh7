<?php
include 'koneksi.php';
$conn->query("TRUNCATE staging_penjualan");
$query = "
INSERT INTO staging_penjualan
(tanggal,produk,kota,jumlah,total_harga)
SELECT
tanggal,
produk,
kota,
jumlah,
(jumlah * harga) as total_harga
FROM transaksi
";
if($conn->query($query)){
    echo "EXTRACT berhasil";
}else{
    echo "EXTRACT gagal";
}
?>