<?php

session_start();
    if( !isset($_SESSION["login"]) ) {
        header("Location: login.php");
        exit;
    }

    require("function.php");
    $id = $_GET['id'];

    $query = query("SELECT * FROM kategori WHERE id_kategori = $id")[0];
    $kategori = $query;

    if(isset($_POST['tombol_submit'])){
        if(ubah_data2($_POST) > 0){
            echo "
                <script>
                    alert('Data berhasil diubah!');
                    document.location.href = 'kategori.php';
                </script>
            ";
        }else{
            echo "
                <script>
                    alert('Data gagal diubah!');
                    document.location.href = 'kategori.php';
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
    <h2>Ubah Data Kategori</h2>
    <a href="kategori.php">Kembali</a>

    <div class="col-md-6 mt-3">
        <form action="" method="POST">

            <!-- Hidden ID -->
            <input type="hidden" name="id_kategori" value="<?= $kategori['id_kategori']; ?>">

            <div class="mb-3">
                <label class="form-label fw-bold">Nama Kategori</label>
                <input type="text" class="form-control" name="nama_kategori" value="<?= $kategori['nama_kategori']; ?>">
            </div>

            <button type="submit" name="tombol_submit" class="btn btn-primary">Update</button>

        </form>
    </div>
</div>

</body>
</html>