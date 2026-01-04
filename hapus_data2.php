<?php

    require("function.php");

    $id = $_GET['id'];

    if(hapus_data2($id) > 0){
        echo "
            <script>
                alert('Data berhasil dihapus!');
                document.location.href = 'fasilitas.php';
            </script>
        ";

    }else{
        echo "
            <script>
                alert('Data gagal dihapus!');
                document.location.href = 'fasilitas.php';
            </script>
        ";
    }

?>