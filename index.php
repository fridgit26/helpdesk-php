<?php

include 'koneksi.php';

$ambil_data = mysqli_query($conn, "SELECT * FROM pengaduan ORDER BY id DESC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $laporan = $_POST['laporan'];

    $query = "INSERT INTO pengaduan (nama, laporan) VALUES ('$nama', '$laporan')";

    

    if (mysqli_query($conn, $query)) {
        echo "<div style='color:green;'> <b> sukses </b> Laporan dari  Laporan telah berhasil di simpan ke database </div><hr>";
    } else {
        echo "Error: ".mysqli_error($conn);
    }

}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1 class="judul">
        Laporan pengaduan
    </h1>
<form action="" method="post"  class="form-laporan">
    <label for="nama" class="form-nama">Nama Anda</label><br>
    <input type="text" name="nama" class="form-input" placeholder="Masukkan nama Anda" id="nama"><br><br>


    <label for="laporan" class="form-laporan">Isi Laporan</label><br>
    <textarea name="laporan" id="laporan" class="form-textarea" placeholder="Masukkan laporan Anda" ></textarea><br><br>


    <button type="submit"  class="form-button">Kirim Laporan</button>

</form>
<hr>
<h2>daftar laporan masuk</h2>
<table>
    <tr>
        <th>No</th>
        <th>Nama pelapor</th>
        <th>Isi laporan</th>
    </tr>
    <?php
    $no= 1;
    while($row = mysqli_fetch_array($ambil_data)){
        ?>

        <tr>
            <td><?php echo $no++;?></td>
            <td><?php echo $row['nama'];?></td>
            <td><?php echo $row['laporan'];?></td>
            <td> <a href="hapus.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin menghapuslaporan ini?')">Hapus</a>
            <td> <a href="edit.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin mengedit laporan ini?')">edit</a>
         </td>
        </tr>
    <?php } ?>
</table>

</body>
</html>