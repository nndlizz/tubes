<?php

session_start();
    if( !isset($_SESSION["login"]) ) {
        header("Location: login.php");
        exit;
    }

    require("function.php");
    $id = $_GET['id'];

    $kamar = query("SELECT * FROM kamar WHERE id = $id")[0];
    $fasilitas = query("SELECT * FROM fasilitas");

    if(isset($_POST['tombol_submit'])){
        if(ubah_data($_POST) > 0){
            echo "
                <script>
                    alert('Data berhasil diubah!');
                    document.location.href = 'kamar.php';
                </script>
            ";
        }else{
            echo "
                <script>
                    alert('Data gagal diubah!');
                    document.location.href = 'kamar.php';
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
    <title>Ubah Data Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container p-4">
    <h2>Ubah Data Kamar</h2>
    <a href="index.php">Kembali</a>

    <div class="col-md-6 mt-3">
        <form action="" method="POST" enctype="multipart/form-data">

            <!-- Hidden ID -->
            <input type="hidden" name="id" value="<?= $kamar['id']; ?>">

            <div class="mb-3">
                <label class="form-label fw-bold">Nama Kamar</label>
                <input type="text" class="form-control" name="nama" value="<?= $kamar['nama']; ?>">
            </div>

            <div class="mb-3">
                          <label>Gambar</label><br>

                          <!-- tampilkan gambar lama -->
                          <img src="img/<?= $kamar['gambar']; ?>" width="120" class="mb-2">

                          <!-- simpan nama file lama -->
                          <input type="hidden" name="gambarLama" value="<?= $kamar['gambar']; ?>">

                          <!-- input file untuk upload baru -->
                          <input type="file" class="form-control" name="gambar">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Tipe Kamar</label>
                <input type="text" class="form-control" name="tipe" value="<?= $kamar['tipe']; ?>">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Harga</label>
                <input type="number" class="form-control" name="harga" value="<?= $kamar['harga']; ?>">
            </div>            

            <button type="submit" name="tombol_submit" class="btn btn-primary">Update</button>

        </form>
    </div>
</div>

</body>
</html>