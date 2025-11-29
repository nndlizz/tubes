<?php

session_start();
    if( !isset($_SESSION["login"]) ) {
        header("Location: login.php");
        exit;
    }

    require("function.php");
    $id = $_GET['id'];

    $buku = query("SELECT * FROM buku WHERE id_buku = $id")[0];
    $kategori = query("SELECT * FROM kategori");

    if(isset($_POST['tombol_submit'])){
        if(ubah_data($_POST) > 0){
            echo "
                <script>
                    alert('Data berhasil diubah!');
                    document.location.href = 'index.php';
                </script>
            ";
        }else{
            echo "
                <script>
                    alert('Data gagal diubah!');
                    document.location.href = 'index.php';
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
    <h2>Ubah Data Buku</h2>
    <a href="index.php">Kembali</a>

    <div class="col-md-6 mt-3">
        <form action="" method="POST" enctype="multipart/form-data">

            <!-- Hidden ID -->
            <input type="hidden" name="id_buku" value="<?= $buku['id_buku']; ?>">

            <div class="mb-3">
                <label class="form-label fw-bold">Judul Buku</label>
                <input type="text" class="form-control" name="judul_buku" value="<?= $buku['judul_buku']; ?>">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Nama Penulis</label>
                <input type="text" class="form-control" name="nama_penulis" value="<?= $buku['nama_penulis']; ?>">
            </div>

             <div class="mb-3">
                <label class="form-label fw-bold">Nama Penerbit</label>
                <input type="text" class="form-control" name="nama_penerbit" value="<?= $buku['nama_penerbit']; ?>">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Tahun Penerbit</label>
                <input type="number" class="form-control" name="tahun_terbit" value="<?= $buku['tahun_terbit']; ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori Buku</label>
                    <select name="id_kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                            <?php foreach($kategori as $row): ?>
                                <option name="id_kategori" value="<?= $row["id_kategori"] ?>"><?= $row["nama_kategori"]?></option>
                            <?php endforeach; ?>
                    </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Deskripsi</label>
                <textarea class="form-control" name="deskripsi"><?= $buku['deskripsi']; ?></textarea>
            </div>

            <div class="mb-3">
                          <label>Gambar</label><br>

                          <!-- tampilkan gambar lama -->
                          <img src="img/<?= $buku['gambar']; ?>" width="120" class="mb-2">

                          <!-- simpan nama file lama -->
                          <input type="hidden" name="gambarLama" value="<?= $buku['gambar']; ?>">

                          <!-- input file untuk upload baru -->
                          <input type="file" class="form-control" name="gambar">
            </div>

            <button type="submit" name="tombol_submit" class="btn btn-primary">Update</button>

        </form>
    </div>
</div>

</body>
</html>