<?php

session_start();
    if( !isset($_SESSION["login"]) ) {
        header("Location: login.php");
        exit;
    }

    require("function.php");
    $id = $_GET['id'];

    $query = query("SELECT * FROM fasilitas WHERE id = $id")[0];
    $fasilitas = $query;

    if(isset($_POST['tombol_submit'])){
        if(ubah_data2($_POST) > 0){
            echo "
                <script>
                    alert('Data berhasil diubah!');
                    document.location.href = 'fasilitas.php';
                </script>
            ";
        }else{
            echo "
                <script>
                    alert('Data gagal diubah!');
                    document.location.href = 'fasilitas.php';
                </script>
            ";
        }
    }
 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Data Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container p-4">
    <h2>Ubah Data Fasilitas</h2>
    <a href="fasilitas.php">Kembali</a>

    <div class="col-md-6 mt-3">
        <form action="" method="POST" enctype="multipart/form-data">

            <!-- Hidden ID -->
            <input type="hidden" name="id" value="<?= $fasilitas['id']; ?>">

            <div class="mb-3">
                <label class="form-label fw-bold">Nama Fasilitas</label>
                <input type="text" class="form-control" name="nama_fasilitas" value="<?= $fasilitas['nama_fasilitas']; ?>">
            </div>
            <div class="mb-3">
                          <label>Gambar</label><br>

                          <!-- tampilkan gambar lama -->
                          <img src="img/<?= $fasilitas['gambar']; ?>" width="120" class="mb-2">

                          <!-- simpan nama file lama -->
                          <input type="hidden" name="gambarLama" value="<?= $fasilitas['gambar']; ?>">

                          <!-- input file untuk upload baru -->
                          <input type="file" class="form-control" name="gambar">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Deskripsi</label>
                <textarea class="form-control" name="deskripsi"><?= $fasilitas['deskripsi']; ?></textarea>
            </div>
            <button type="submit" name="tombol_submit" class="btn btn-primary">Update</button>

        </form>
    </div>
</div>

</body>
</html>