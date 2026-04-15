<?php 
// cek apakah tombol kirim sudah di tekan

if ($_SERVER["REQUEST_METHOD"]== "POST"){
    $nama = $_POST['nama'];
     $laporan = $_POST['laporan'];


echo "<div style= 'color:green;'><b>sukses</b>laporan dari <b>$nama</b>telah diterima;<i>$laporan</i></div><hr>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem pengaduan -helpdesk</title>
</head>
<body>
    <h1>Kirim laporan pengaduan</h1>
    <form>
        <label>nama anda:</label><br>
        <input type="text" name= "nama" placeholder="masukkan nama..."><br><br>

        <label>isi laporan </label><br>
        <textarea name="laporan" placeholder="Tulis kendala disini"></textarea><br><br>

        <button type="submit">Kirim sekarang</button>
    </form>
</body>
</html>