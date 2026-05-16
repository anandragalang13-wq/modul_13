<html>
<head>
    <title>Penanganan Form Listbox</title>
</head>
<body>
    <form action="Proses_ListBox.php" method="post" name="input">
        <h2>Pilih Hobby Anda:</h2>
        <select name="hobby[]" size="4" multiple>
            <option value="Berenang">Berenang</option>
            <option value="Sepak Bola">Sepak Bola</option>
            <option value="Membaca">Membaca</option>
            <option value="Coding">Coding</option>
            <option value="Traveling">Traveling</option>
        </select>
        <br><br>
        <input type="submit" name="Pilih" value="Pilih">
    </form>
</body>
</html>