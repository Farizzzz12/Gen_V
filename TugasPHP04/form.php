<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Nilai Mahasiswa</title>
</head>
<body>
    <h1>Form Nilai Mahasiswa</h1>
    <form method="post">
        Username : <input type="text" name="username" required><br><br>
        Password : <input type="password" name="password" required><br><br>
        Mata Kuliah :
        <select name="matakuliah" required>
            <option value="">-- Pilih Mata Kuliah --</option>
            <option value="Software Development">Software Development</option>
            <option value="Digital Marketing">Digital Marketing</option>
        </select><br><br>
        Nilai : <input type="number" name="nilai" min="0" max="100" required><br><br>
        <button type="submit">Proses</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username   = htmlspecialchars($_POST['username']);
        $matakuliah = htmlspecialchars($_POST['matakuliah']);
        $nilai      = (float) $_POST['nilai'];

        if ($nilai >= 70) {
            $status = "Lulus";
        } else {
            $status = "Tidak Lulus";
        }

        echo "<h3>Hasil Penilaian:</h3>";
        echo "Username : " . $username . "<br>";
        echo "Mata Kuliah : " . $matakuliah . "<br>";
        echo "Nilai : " . $nilai . "<br>";
        echo "Status : " . $status;
    }
    ?>
</body>
</html>