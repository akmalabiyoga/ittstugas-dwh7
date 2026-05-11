<?php
$conn = new mysqli("dw7-mysql","mysqluser","secret","dw7");
if($conn->connect_error){   
die("Koneksi gagal");
}
?>