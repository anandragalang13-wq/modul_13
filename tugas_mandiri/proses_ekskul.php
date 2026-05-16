<!-- proses_ekskul.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hasil Pendaftaran</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header text-center">
            <h3>Hasil Pendaftaran</h3>
        </div>

        <div class="card-body">

            <?php

            $nama = $_POST['nama'];
            $kelas = $_POST['kelas'];
            $jk = $_POST['jk'];
            $agama = $_POST['agama'];
            $alamat = $_POST['alamat'];

            echo "
            <p><b>Nama :</b> $nama</p>
            <p><b>Kelas :</b> $kelas</p>
            <p><b>Jenis Kelamin :</b> $jk</p>
            <p><b>Agama :</b> $agama</p>
            <p><b>Alamat :</b> $alamat</p>
            ";

            echo "<b>Ekskul Pilihan :</b><br>";

            foreach($_POST['ekskul'] as $data){
                echo "- $data <br>";
            }

            echo "<br><b>Hobi :</b><br>";

            foreach($_POST['hobi'] as $hobi){
                echo "- $hobi <br>";
            }

            ?>

        </div>

    </div>

</div>

</body>
</html>