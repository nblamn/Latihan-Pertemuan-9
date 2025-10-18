<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post" action="">
        <table>
            <tr>
                <td>Nim</td>
                <td><input type="text" size="20" name="nim" value="<?php if(isset($_POST['nim'])) echo htmlspecialchars($_POST['nim'], ENT_QUOTES,'UTF-8');?>"></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td><input type="text" size="20" name="nama" value="<?php if(isset($_POST['nama'])) echo htmlspecialchars($_POST['nama'], ENT_QUOTES,'UTF-8');?>"></td>
            </tr>
            <tr>
                <td>Jurusan</td>
                <td><input type="text" size="20" name="jurusan" value="<?php if(isset($_POST['jurusan'])) echo htmlspecialchars($_POST['jurusan'], ENT_QUOTES,'UTF-8');?>"></td>
            </tr>
            <tr>
                <td>Fakultas</td>
                <td><input type="text" size="20" name="fakultas" value="<?php if(isset($_POST['fakultas'])) echo htmlspecialchars($_POST['fakultas'], ENT_QUOTES,'UTF-8');?>"></td>
            </tr>
            <tr>
                <td colspan="2"><input type="submit" name="tambah" value="Tambah"></td>
            </tr>
        </table>
    </form>

<?php

// handle form submission with validation
if (isset($_POST['tambah'])) {
    $errors = [];
    $nim = trim($_POST['nim'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $jurusan = trim($_POST['jurusan'] ?? '');
    $fakultas = trim($_POST['fakultas'] ?? '');

    if ($nim === '') $errors[] = 'Nim harus diisi.';
    if ($nama === '') $errors[] = 'Nama harus diisi.';
    if ($jurusan === '') $errors[] = 'Jurusan harus diisi.';
    if ($fakultas === '') $errors[] = 'Fakultas harus diisi.';

    if (!empty($errors)) {
        echo '<div style="color:red"><ul>';
        foreach ($errors as $e) echo '<li>' . htmlspecialchars($e, ENT_QUOTES, 'UTF-8') . '</li>';
        echo '</ul></div>';
    } else {
        // sanitize for output
        $nim_safe = htmlspecialchars($nim, ENT_QUOTES, 'UTF-8');
        $nama_safe = htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
        $jurusan_safe = htmlspecialchars($jurusan, ENT_QUOTES, 'UTF-8');
        $fakultas_safe = htmlspecialchars($fakultas, ENT_QUOTES, 'UTF-8');

        echo "<table border='1' style='margin-top:10px'>
            <tr>
                <th>Nim</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Fakultas</th>
            </tr>
            <tr>
                <td>$nim_safe</td>
                <td>$nama_safe</td>
                <td>$jurusan_safe</td>
                <td>$fakultas_safe</td>
            </tr>
        </table>";
    }
}

session_start();

if(isset($_SESSION["mahasiswa"])) {
    $_SESSION["mahasiswa"] = array();    
}
if(isset($_POST['tambah'])) {
    
    }

?>
</body>
</html>