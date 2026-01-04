<?php 

$conn = mysqli_connect("localhost", "root", "", "webkosan");

// fungsi ambil data
function query($query){
    global $conn;

    $result = mysqli_query($conn, $query);
    $rows = [];
    while( $row = mysqli_fetch_assoc($result) ) {
        $rows[] = $row;
    }
    return $rows;
}

// fungsi cari data kamar
function search_data($keyword, $awal = null, $limit = null) {
    $query = "SELECT * FROM kamar";

    if ($keyword != "") {
        $query .= " WHERE nama LIKE '%$keyword%' OR tipe LIKE '%$keyword%'";
    }

    if ($awal !== null && $limit !== null) {
        $query .= " LIMIT $awal, $limit";
    }

    return query($query);
}


// fungsi cari data fasilitas
function search_data2($keyword){
    global $conn;

    $keyword = mysqli_real_escape_string($conn, $keyword);
    $query = "SELECT * FROM fasilitas WHERE nama_fasilitas LIKE '%$keyword%' ORDER BY id DESC";
    return query($query);
}

// fungsi tambah data
function tambah_data($data){
    global $conn;

    $nama_kamar     = $data['nama'];
    $gambar         = upload_gambar($nama_kamar);  
                    if( !$gambar ) {
                        return false;
                    }
    $tipe           = $data['tipe'];
    $harga          = $data['harga'];

    $query = "INSERT INTO kamar 
                (nama, gambar, tipe, harga)
              VALUES 
                ('$nama_kamar', '$gambar', '$tipe','$harga')
             ";
    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// tambah data fasilitas
function tambah_data2($data){
    global $conn;

    $nama           = $data['nama_fasilitas'];
    $gambar         = upload_gambar($nama);  
                    if( !$gambar ) {
                        return false;
                    }
    $deskripsi     = $data['deskripsi'];

    $query = "INSERT INTO fasilitas (nama_fasilitas, gambar, deskripsi) VALUES ('$nama', '$gambar', '$deskripsi')";

    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

// fungsi ubah data kamar
function ubah_data($data){
    global $conn;

    $id         = $data['id'];
    $nama_kamar = $data['nama'];
    $gambarLama = $data['gambarLama'];
        if($_FILES['gambar']['error'] === 4){
            $gambar = $gambarLama;
        }else{
            $gambar = upload_gambar($nama_kamar); // kalau punya function upload
        }
    $tipe       = $data['tipe'];
    $harga      = $data['harga'];

    $query = "UPDATE kamar SET 
                nama = '$nama_kamar',
                gambar = '$gambar',
                tipe = '$tipe',
                harga = '$harga'
              WHERE id = $id";
    
    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);
}

// fungsi ubah data fasilitas
function ubah_data2($data){
    global $conn;

    $id         = $data['id'];
    $nama       = $data['nama_fasilitas'];
    $gambarLama = $data['gambarLama'];

        if($_FILES['gambar']['error'] === 4){
            $gambar = $gambarLama;
        }else{
            $gambar = upload_gambar2($nama); // kalau punya function upload
        }
    $deskripsi = $data['deskripsi'];


    $query = "UPDATE fasilitas SET
                nama_fasilitas    = '$nama',
                deskripsi         = '$deskripsi',
                gambar            = '$gambar'
              WHERE id = $id";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// fungsi hapus data kamar
function hapus_data($id){
    global $conn;

    $query = "DELETE FROM kamar WHERE id = $id";

    $result = mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// fungsi hapus data fasilitas
function hapus_data2($id){
    global $conn;

    $query = "DELETE FROM fasilitas WHERE id = $id";
    $result = mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

// fungsi untuk upload gambar
function upload_gambar($nama_kamar) {
    global $conn;

    // setting gambar
    $namaFile   = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error      = $_FILES['gambar']['error'];
    $tmpName    = $_FILES['gambar']['tmp_name'];

    // cek apakah tidak ada gambar yang diupload
    if( $error === 4 ) {
        echo "<script>
                alert('pilih gambar terlebih dahulu!');
              </script>";
        return false;
    }

    // cek apakah yang diupload adalah gambar
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));
    if( !in_array($ekstensiGambar, $ekstensiGambarValid) ) {
        echo "<script>
                alert('yang anda upload bukan gambar!');
              </script>";
        return false;
    }

    // cek jika ukurannya terlalu besar
    // maks --> 2MB
    if( $ukuranFile > 2000000 ) {
        echo "<script>
                alert('ukuran gambar terlalu besar!');
              </script>";
        return false;
    }

    // lolos pengecekan, gambar siap diupload
    // generate nama gambar baru
    $namaFileBaru = $nama_kamar;
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiGambar;

    move_uploaded_file($tmpName, 'dist/assets/img/' . $namaFileBaru);

    return $namaFileBaru;
}

//function upload gambar fasilitas
function upload_gambar2($nama_fasilitas) {
    global $conn;

    // setting gambar
    $namaFile   = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error      = $_FILES['gambar']['error'];
    $tmpName    = $_FILES['gambar']['tmp_name'];

    // cek apakah tidak ada gambar yang diupload
    if( $error === 4 ) {
        echo "<script>
                alert('pilih gambar terlebih dahulu!');
              </script>";
        return false;
    }

    // cek apakah yang diupload adalah gambar
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));
    if( !in_array($ekstensiGambar, $ekstensiGambarValid) ) {
        echo "<script>
                alert('yang anda upload bukan gambar!');
              </script>";
        return false;
    }

    // cek jika ukurannya terlalu besar
    // maks --> 2MB
    if( $ukuranFile > 2000000 ) {
        echo "<script>
                alert('ukuran gambar terlalu besar!');
              </script>";
        return false;
    }

    // lolos pengecekan, gambar siap diupload
    // generate nama gambar baru
    $namaFileBaru = $nama_fasilitas;
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiGambar;

    move_uploaded_file($tmpName, 'dist/assets/img/' . $namaFileBaru);

    return $namaFileBaru;
}

// fungsi booking
function booking($data){
    global $conn;

    if (!isset($_SESSION['id_penghuni'])) {
        return 0;
    }

    $id_penghuni = $_SESSION['id_penghuni'];
    $id_kamar = $data['id_kamar'];
    $nama = $data['nama'];
    $no_hp = $data['no_hp'];
    $tgl_masuk = $data['tgl_masuk'];

    mysqli_query($conn, "INSERT INTO booking
        (id_penghuni, id_kamar, nama, no_hp, status, tgl_masuk)
        VALUES
        ('$id_penghuni', '$id_kamar', '$nama', '$no_hp', 'aktif', '$tgl_masuk')
    ");

    if (mysqli_affected_rows($conn) <= 0) return 0;

    mysqli_query($conn, "UPDATE kamar
        SET status = 'tidak tersedia'
        WHERE id = '$id_kamar'
    ");

    return mysqli_affected_rows($conn);
}

// fungsi registrasi admin
function register($data_register){
    global $conn;
    // global conn biar bisa akses variabel con di luar fungsi, bisa juga agar koneksi ke database
    // kita tampung dulu data-data yang dikirimkan dari file register.php melalui $data_register ke dalam variabel

    $username = strtolower($data_register['username']);
    $kontak = $data_register['kontak'];
    $email = $data_register['email'];
    $password = mysqli_real_escape_string($conn, $data_register['password']);
    // strlower biar hurufnya otomatis kecil semua, mysqli_real_escape biar simbol seperti titik koma di password ga merusak query sql

    // cek username sudah ada atau belum
    $query = mysqli_query($conn, "SELECT username FROM admin WHERE username = '$username'");

    $result = mysqli_fetch_assoc($query);
    // arrasy ditampilkan dalam bentuk assosiativ (fetch_assoc)

    if($result != NULL){
        return "Username sudah terdaftar di database!";
    } 
    
    if(strlen($password) < 8 ){
        return "Password minimal 8 karakter!";
    }

    // enkripsi password menggunakan hash, hash itu biar ga tertampil di databes (demi keamana)
    $password = password_hash($password, PASSWORD_DEFAULT);

    // tambahkan userbaru ke database
    mysqli_query($conn, "INSERT INTO admin (id, username, kontak, email, password) VALUES('', '$username', '$kontak', '$email', '$password')");
   
    return true;
}

// fungsi login admin
function login($data){
    global $conn;

    // session_start();
    // Session = tempat penyimpanan data sementara di server yang dipakai untuk mengidentifikasi user yang sedang aktif di website, selama belom log out server masih menegnali 

    $username = $data['username'];
    $password = $data['password'];

    // cek username sudah ada atau belum
    $query = "SELECT * FROM admin WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    // var_dump($result);
    // die;

     // Cek user ada atau tidak
    if(mysqli_num_rows($result) === 1){
        $row = mysqli_fetch_assoc($result);

        // Verify password
        if(password_verify($password, $row["password"])) {
            $_SESSION['login'] = true;
            $_SESSION['nama'] = $row['nama'];
            return true;
        } else {
            return "Password salah!";
        }

    } else {
        return "Username tidak ditemukan!"; // username tidak ditemukan
    }
}

// fungsi registrasi penghuni
function register2($data){
    global $conn;

    $nama     = htmlspecialchars($data['username']);
    $alamat   = htmlspecialchars($data['alamat']);
    $kontak   = htmlspecialchars($data['kontak']);
    $email    = htmlspecialchars($data['email']);

    $password = $data['password']; 
    $password = password_hash($password, PASSWORD_DEFAULT); 

    mysqli_query($conn, "INSERT INTO penghuni 
        (nama, alamat, kontak, email, password)
        VALUES
        ('$nama', '$alamat', '$kontak', '$email', '$password')
    ");

    return mysqli_affected_rows($conn);
}


//fungsi login penghuni
function loginPenghuni($data): bool {
    global $conn;

    $email = trim($data['email']);
    $password = $data['password'];

    $result = mysqli_query(
        $conn,
        "SELECT * FROM penghuni WHERE email = '$email' LIMIT 1"
    );

    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {
            $_SESSION['login_penghuni'] = true;
            $_SESSION['id_penghuni'] = $row['id'];
            $_SESSION['nama'] = $row['nama'];
            $_SESSION['email'] = $row['email'];
            return true;
        }
    }
    return false;
}

?>