<?php
include 'koneksi.php';
$query = "
SELECT bulan, SUM(total_penjualan) total
FROM fact_penjualan
GROUP BY bulan
";
$result = $conn->query($query);
$bulan = [];
$total = [];
while($row = $result->fetch_assoc()){
$bulan[] = "Bulan ".$row['bulan'];
$total[] = $row['total'];
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard ETL</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<h2>Grafik Penjualan Bulanan</h2>
<canvas id="chart"></canvas>
<script>
new Chart(document.getElementById('chart'), {
type: 'bar',
data: {
labels: <?= json_encode($bulan) ?>,
datasets: [{
label: 'Penjualan',
data: <?= json_encode($total) ?>
}]
}
});
</script>
</body>
</html>