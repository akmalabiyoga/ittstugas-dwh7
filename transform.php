<?php
include 'koneksi.php';
$result = $conn->query("
SELECT
MONTH(tanggal) as bulan,
YEAR(tanggal) as tahun,
produk,
kota,
SUM(jumlah) as total_jumlah,
SUM(total_harga) as total_penjualan
FROM staging_penjualan
GROUP BY
MONTH(tanggal),
YEAR(tanggal),
produk,
kota
");
echo "<h2>HASIL TRANSFORMASI</h2>";
echo "<table border='1'>
<tr>
<th>Bulan</th>
<th>Tahun</th>
<th>Produk</th>
<th>Kota</th>
<th>Total Jumlah</th>
<th>Total Penjualan</th>
</tr>";
while($row = $result->fetch_assoc()){
echo "<tr>
<td>{$row['bulan']}</td>
<td>{$row['tahun']}</td>
<td>{$row['produk']}</td>
<td>{$row['kota']}</td>
<td>{$row['total_jumlah']}</td>
<td>{$row['total_penjualan']}</td>
</tr>";
}
echo "</table>";
?>