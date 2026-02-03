<?php 
// update_siswa.php
include 'koneksi.php';

// capture data from the form
$id = $_POST['id'];
$nis = $_POST['nis'];
$nama = $_POST['nama'];
$jk = $_POST['jk'];
$tgl = $_POST['tgl_lahir'];
$kelas = $_POST['kelas'];
$jurusan = $_POST['jurusan'];
$ket = $_POST['keterangan'];

// Update query
mysqli_query($koneksi, "UPDATE siswa SET nis='$nis', nama='$nama', jk='$jk', tgl_lahir='$tgl', kelas='$kelas', jurusan='$jurusan', keterangan='$ket' WHERE id='$id'");

// Redirect back to list
header("location:siswa.php");
?>