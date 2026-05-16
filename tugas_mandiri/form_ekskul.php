<!-- form_ekskul.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Ekstrakurikuler</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header text-center">
            <h3>Form Pendaftaran Ekstrakurikuler</h3>
        </div>

        <div class="card-body">

            <form action="proses_ekskul.php" method="POST">

                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Kelas</label>
                    <input type="text" name="kelas" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Jenis Kelamin</label>
                    <br>

                    <input type="radio" name="jk" value="Laki-laki">
                    Laki-laki

                    <br>

                    <input type="radio" name="jk" value="Perempuan">
                    Perempuan
                </div>

                <div class="mb-3">
                    <label>Pilih Ekstrakurikuler</label>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="ekskul[]" value="Futsal">
                        <label class="form-check-label">Futsal</label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="ekskul[]" value="Basket">
                        <label class="form-check-label">Basket</label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="ekskul[]" value="PMR">
                        <label class="form-check-label">PMR</label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="ekskul[]" value="Paskibra">
                        <label class="form-check-label">Paskibra</label>
                    </div>
                </div>

                <div class="mb-3">
                    <label>Agama</label>

                    <select name="agama" class="form-select">
                        <option>Islam</option>
                        <option>Kristen</option>
                        <option>Hindu</option>
                        <option>Budha</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Alamat</label>

                    <textarea name="alamat" class="form-control" rows="4"></textarea>
                </div>

                <div class="mb-3">
                    <label>Hobi</label>

                    <select name="hobi[]" class="form-select" multiple>
                        <option>Membaca</option>
                        <option>Gaming</option>
                        <option>Olahraga</option>
                        <option>Musik</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-success">
                    Daftar
                </button>

                <button type="reset" class="btn btn-danger">
                    Reset
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>