<?php
// hapus.php
include 'koneksi.php';

// Get the ID from the URL
$id = $_GET['id'];

// Delete query
// MAKE SURE 'id' matches your database column name (e.g., might be 'nis')
mysqli_query($koneksi, "DELETE FROM siswa WHERE id='$id'");

// Redirect back to the main page
header("location:siswa.php");

?>