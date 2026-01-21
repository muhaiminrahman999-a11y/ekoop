<?php
$conn = mysqli_connect("localhost", "root", "", "auth_system");

if (!$conn) {
    die("Gagal sambung DB");
}

// Ambil harga terakhir
$q = mysqli_query($conn, "SELECT harga FROM saham ORDER BY tarikh DESC LIMIT 1");
$row = mysqli_fetch_assoc($q);

$harga_lama = $row['harga'];

// Kira naik / turun rawak
$peratus = rand(-20, 30) / 100;
$harga_baru = $harga_lama + ($harga_lama * $peratus);

// Simpan harga baru
mysqli_query($conn, "
    INSERT INTO saham (tarikh, harga)
    VALUES (CURDATE(), '$harga_baru')
");

echo "Saham berjaya dikemaskini: RM " . number_format($harga_baru, 2);
