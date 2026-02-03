<?php
$koneksi = mysqli_connect("localhost", "root", "", "sekolah");

//check connection
if(mysqli_connect_errno()){
    echo "connection lost : " . mysqli_connect_errno();
}
?>