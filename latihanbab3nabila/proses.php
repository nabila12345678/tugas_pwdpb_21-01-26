<?php
$nama   = $_POST['nama'];
$kode   = $_POST['kode'];
$kelas  = $_POST['kelas'];
$jumlah = $_POST['jumlah'];

// Menentukan nama pesawat & harga
if($kode=="GRD"){
    $pesawat = "Garuda";
    if($kelas=="Eksekutif") $harga=1500000;
    elseif($kelas=="Bisnis") $harga=900000;
    else $harga=500000;
}
elseif($kode=="MPT"){
    $pesawat = "Merpati";
    if($kelas=="Eksekutif") $harga=1200000;
    elseif($kelas=="Bisnis") $harga=800000;
    else $harga=400000;
}
else{
    $pesawat = "Batavia";
    if($kelas=="Eksekutif") $harga=1000000;
    elseif($kelas=="Bisnis") $harga=700000;
    else $harga=300000;
}

$total = $harga * $jumlah;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hasil Pemesanan</title>
    <style>
        .hasil{
            width: 420px;
            border: 1px solid #000;
            padding: 15px;
            margin: 40px auto;
            font-family: Courier New;
        }
    </style>
</head>
<body>

<div class="hasil">
<pre>
====================================
PEMESANAN TIKET ONLINE
JAKARTA - MALAYSIA
====================================
Nama         : <?= $nama ?>
Nama Pesawat : <?= $pesawat ?>
Kelas        : <?= $kelas ?>
Harga Tiket  : <?= $harga ?>
Jumlah Tiket : <?= $jumlah ?>
Total Bayar  : <?= $total ?>
====================================
</pre>
</div>

</body>
</html>
