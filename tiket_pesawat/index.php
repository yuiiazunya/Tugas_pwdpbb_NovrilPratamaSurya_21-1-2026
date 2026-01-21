<!DOCTYPE html>
<html>
<head>
    <title>Tiket Online Jakarta - Malaysia</title>
</head>
<body>

<h3 align="center">TIKET ONLINE JAKARTA - MALAYSIA</h3>

<form method="post" action="proses.php">
<table align="center" border="0" cellpadding="5">
    <tr>
        <td>Nama</td>
        <td>:</td>
        <td><input type="text" name="nama" required></td>
    </tr>
    <tr>
        <td>Pilih Kode Pesawat</td>
        <td>:</td>
        <td>
            <select name="kode">
                <option value="GRD">GRD</option>
                <option value="MPT">MPT</option>
                <option value="BTV">BTV</option>
            </select>
        </td>
    </tr>
    <tr>
        <td>Pilih Kelas</td>
        <td>:</td>
        <td>
            <input type="radio" name="kelas" value="Eksekutif" required> Eksekutif<br>
            <input type="radio" name="kelas" value="Bisnis"> Bisnis<br>
            <input type="radio" name="kelas" value="Ekonomi"> Ekonomi
        </td>
    </tr>
    <tr>
        <td>Jumlah Tiket</td>
        <td>:</td>
        <td><input type="number" name="jumlah" required></td>
    </tr>
    <tr>
        <td colspan="3" align="center">
            <input type="submit" value="SIMPAN">
            <input type="reset" value="BATAL">
        </td>
    </tr>
</table>
</form>

</body>
</html>
