<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Data</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        form { max-width: 420px; margin: auto; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, select, button { width: 100%; padding: 8px; margin-top: 6px; }
        .result { background: #f5f5f5; padding: 12px; margin-top: 20px; border-radius: 6px; }
    </style>
</head>
<body>
    <h1>Form Input Data Mahasiswa</h1>
    <form method="post" action="">
        <label for="nim">NIM</label>
        <input type="text" id="nim" name="nim" required>

        <label for="kelas">Kelas</label>
        <input type="text" id="kelas" name="kelas" required>

        <label for="matakuliah">Mata Kuliah</label>
        <input type="text" id="matakuliah" name="matakuliah" required>

        <label for="jurusan">Jurusan</label>
        <select id="jurusan" name="jurusan" required>
            <option value="">-- Pilih Jurusan --</option>
            <option value="SI">SI</option>
            <option value="TI">TI</option>
        </select>

        <button type="submit">Kirim</button>
    </form>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <?php
            $nim = htmlspecialchars($_POST['nim'] ?? '');
            $kelas = htmlspecialchars($_POST['kelas'] ?? '');
            $matakuliah = htmlspecialchars($_POST['matakuliah'] ?? '');
            $jurusan = htmlspecialchars($_POST['jurusan'] ?? '');
        ?>
        <div class="result">
            <h2>Data Diterima</h2>
            <p><strong>NIM:</strong> <?= $nim ?></p>
            <p><strong>Kelas:</strong> <?= $kelas ?></p>
            <p><strong>Mata Kuliah:</strong> <?= $matakuliah ?></p>
            <p><strong>Jurusan:</strong> <?= $jurusan ?></p>
        </div>
    <?php endif; ?>
</body>
</html>
