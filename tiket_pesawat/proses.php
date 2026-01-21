<?php
$nama   = $_POST['nama'];
$kode   = $_POST['kode'];
$kelas  = $_POST['kelas'];
$jumlah = $_POST['jumlah'];

/* Data Pesawat */
if ($kode == "GRD") {
    $nama_pesawat = "Garuda";
    if ($kelas == "Eksekutif") $harga = 1500000;
    elseif ($kelas == "Bisnis") $harga = 900000;
    else $harga = 500000;
}
elseif ($kode == "MPT") {
    $nama_pesawat = "Merpati";
    if ($kelas == "Eksekutif") $harga = 1200000;
    elseif ($kelas == "Bisnis") $harga = 800000;
    else $harga = 400000;
}
elseif ($kode == "BTV") {
    $nama_pesawat = "Batavia";
    if ($kelas == "Eksekutif") $harga = 1000000;
    elseif ($kelas == "Bisnis") $harga = 700000;
    else $harga = 300000;
}

$total = $harga * $jumlah;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hasil Pemesanan</title>
</head>
<body>

<h3 align="center">PEMESANAN TIKET ONLINE JAKARTA - MALAYSIA</h3>

<table align="center" border="0" cellpadding="5">
    <tr>
        <td>Nama</td>
        <td>:</td>
        <td><?= $nama; ?></td>
    </tr>
    <tr>
        <td>Nama Pesawat</td>
        <td>:</td>
        <td><?= $nama_pesawat; ?></td>
    </tr>
    <tr>
        <td>Kelas</td>
        <td>:</td>
        <td><?= $kelas; ?></td>
    </tr>
    <tr>
        <td>Harga Tiket</td>
        <td>:</td>
        <td><?= $harga; ?></td>
    </tr>
    <tr>
        <td>Jumlah Tiket</td>
        <td>:</td>
        <td><?= $jumlah; ?></td>
    </tr>
    <tr>
        <td>Total Bayar</td>
        <td>:</td>
        <td><?= $total; ?></td>
    </tr>
</table>

</body>
</html>
