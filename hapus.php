<?php include 'koneksi.php'; // Hubungkankedatabase

// Ambil ID dariURL (menggunakan $_GET) 
$id = $_GET['id'];

// PerintahSQL untuk menghapus data berdasarkanID
 $query = "DELETE FROM pengaduan WHERE id = '$id'";
 if (mysqli_query($conn, $query)) {
    // Jikaberhasil, lemparkembalikehalamanutama
     header("location:index.php");

     } else { 
        echo "Gagalmenghapus data: " .
         mysqli_error($conn); } 
         ?>