<!-- Manggil POST-->
<?php
$name = $_POST['nama'] ?? '';
$nim = $_POST['nim'] ?? '';
$prodi = $_POST['prodi'] ?? '';
$gender = $_POST['jk'] ?? '';
$hobies = $_POST['hobi'] ?? [];
$address = $_POST['alamat'] ?? '';

$hoby = implode(", ", $hobies);

$search = $_GET['search'] ?? '';

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelvin Febrianto(3337240010)</title>
    <link rel="stylesheet" href="biodatamahasiswa.css">
</head>
<body>
    <!-- Menu-->
    <nav>
        <button onclick="tampilkanForm('biodata')">Form Biodata</button>
        <button onclick="tampilkanForm('cari')">Form Pencarian</button>
    </nav>

    <!-- Form Biodata -->
    <div class="container" id="biodata">
        <h2>Form Biodata Mahasiswa</h2>
        <form action="" method="POST"> 
            <label>Nama Lengkap:</label>
            <input type="text" name="nama" required><br><br>

            <label>NIM:</label>
            <input type="text" name="nim" required><br><br>

            <label>Program Studi:</label>
            <select name="prodi" required>
                <option value="">-- Pilih --</option>
                <option>Informatika</option>
                <option>Sistem Informasi</option>
                <option>Teknik Elektro</option>
            </select><br><br>

            <label>Jenis Kelamin:</label>
            <input type="radio" name="jk" value="Laki-laki" required> Laki-laki
            <input type="radio" name="jk" value="Perempuan"> Perempuan<br><br>

            <label>Hobi:</label>
            <input type="checkbox" name="hobi[]" value="Membaca"> Membaca
            <input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga
            <input type="checkbox" name="hobi[]" value="Game"> Game<br><br>

            <label>Alamat:</label><br>
            <textarea name="alamat" rows="3" required></textarea><br><br>

            <input type="submit" value="Kirim">
        </form>
    </div>

    <!-- Form Pencarian -->
    <div class="container" id="cari" style="display:none;">
        <h2>Form Pencarian Mahasiswa</h2>
        <form action="" method="GET">
            <label>Cari Nama / NIM:</label>
            <input type="text" name="search" placeholder="Masukkan kata kunci" required>
            <input type="submit" value="Cari">
        </form>

        <?php if (!empty($search)): ?>
            <p>Anda mencari data dengan kata kunci: <b><?= htmlspecialchars($search) ?></b></p>
        <?php endif; ?>

    <!-- Table Form -->
        <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th colspan="3">Data Mahasiswa</th>
        </tr>
        <tr>
            <td>Nama Lengkap</td>
            <td>:</td>
            <td><?= $name ?></td>
        </tr>
        <tr>
            <td>NIM</td>
            <td>:</td>
            <td><?= $nim ?></td>
        </tr>
        <tr>
            <td>Program Studi</td>
            <td>:</td>
            <td><?= $prodi ?></td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td>:</td>
            <td><?= $gender ?></td>
        </tr>
        <tr>
            <td>Hobi</td>
            <td>:</td>
            <td><?= $hoby ?></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>:</td>
            <td><?= $address ?></td>
        </tr>
    </table>
    <br>
    </div>
    
 <!-- Form Biodata/FormPencarian -->
    <script>
        function tampilkanForm(id) {
            document.getElementById('biodata').style.display = 'none';
            document.getElementById('cari').style.display = 'none';
            document.getElementById(id).style.display = 'block';
        }
    </script>
</body>
</html>
