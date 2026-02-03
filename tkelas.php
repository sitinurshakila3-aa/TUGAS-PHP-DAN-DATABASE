<?php
include 'koneksi.php';

$id_kelas = $_POST['id_kelas'];
$nama_kelas = $_POST['nama_kelas'];

// Menambahkan 's' pada VALUES dan memastikan variabel masuk ke query
$query = mysqli_query($koneksi, "INSERT INTO kelas VALUES ('$id_kelas', '$nama_kelas')");

if($query){
    header("location:kelas.php");
} else {
    echo "Gagal input data: " . mysqli_error($koneksi);
}
?>