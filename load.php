<?php
include 'koneksi.php';
$conn->query("TRUNCATE fact_penjualan");
$query = "
INSERT INTO fact_penjualan
(bulan,tahun,produk,kota,total_jumlah,total_penjualan)
SELECT
MONTH(tanggal),
YEAR(tanggal),
produk,
kota,
SUM(jumlah),
SUM(total_harga)
FROM staging_penjualan
GROUP BY
MONTH(tanggal),
YEAR(tanggal),
produk,
kota
";
if($conn->query($query)){
echo "LOAD berhasil";
}else{
echo "LOAD gagal";
}
?>