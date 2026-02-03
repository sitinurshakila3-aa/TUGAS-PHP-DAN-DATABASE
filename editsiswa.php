<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Siswa</title>
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body class="bg-gradient-primary">
    <div class="container">
        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
                <div class="p-5">
                    <div class="text-center">
                        <h1 class="h4 text-gray-900 mb-4">Edit Data Siswa</h1>
                    </div>

                    <?php
                    include 'koneksi.php';
                    $id = $_GET['id'];
                    $data = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id='$id'");
                    while($d = mysqli_fetch_array($data)){
                    ?>

                    <form action="update_siswa.php" method="post">
                        <input type="hidden" name="id" value="<?php echo $d['id']; ?>">

                        <div class="form-group">
                            <label>NIS</label>
                            <input type="text" name="nis" class="form-control" value="<?php echo $d['nis']; ?>">
                        </div>
                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" name="nama" class="form-control" value="<?php echo $d['nama']; ?>">
                        </div>
                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <select name="jk" class="form-control">
                                <option value="<?php echo $d['jk']; ?>"><?php echo $d['jk']; ?> (Saat Ini)</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="tgl_lahir" class="form-control" value="<?php echo $d['tgl_lahir']; ?>">
                        </div>
                         <div class="form-group">
                            <label>Kelas</label>
                            <input type="text" name="kelas" class="form-control" value="<?php echo $d['kelas']; ?>">
                        </div>
                        <div class="form-group">
                            <label>Jurusan</label>
                            <input type="text" name="jurusan" class="form-control" value="<?php echo $d['jurusan']; ?>">
                        </div>
                        <div class="form-group">
                            <label>Keterangan</label>
                            <textarea name="keterangan" class="form-control"><?php echo $d['keterangan']; ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-user btn-block">
                            Update Data
                        </button>
                        <a href="siswa.php" class="btn btn-secondary btn-user btn-block">Batal</a>
                    </form>

                    <?php 
                    } // end while
                    ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>