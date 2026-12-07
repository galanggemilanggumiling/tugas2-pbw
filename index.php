
<?php

function hitungNilaiAkhir($tugas, $uts, $uas) {
    return ($tugas * 0.3) + ($uts * 0.3) + ($uas * 0.4);
}

function tentukanGrade($nilaiAkhir) {
    if ($nilaiAkhir >= 85) {
        return "A";
    } elseif ($nilaiAkhir >= 75) {
        return "B";
    } elseif ($nilaiAkhir >= 65) {
        return "C";
    } elseif ($nilaiAkhir >= 50) {
        return "D";
    } else {
        return "E";
    }
}

function tentukanStatus($nilaiAkhir) {
    return $nilaiAkhir >= 65 ? "Lulus" : "Tidak Lulus";
}

function validasiNilai($nilai) {
    return is_numeric($nilai) && $nilai >= 0 && $nilai <= 100;
}

$nama = "";
$nim = "";
$tugas = "";
$uts = "";
$uas = "";

$hasil = false;
$pesanError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $nim = trim($_POST["nim"] ?? "");
    $tugas = $_POST["tugas"] ?? "";
    $uts = $_POST["uts"] ?? "";
    $uas = $_POST["uas"] ?? "";

    if ($nama == "" || $nim == "") {
        $pesanError = "Nama dan NIM wajib diisi.";
    } elseif (
        !validasiNilai($tugas) ||
        !validasiNilai($uts) ||
        !validasiNilai($uas)
    ) {
        $pesanError = "Nilai harus berupa angka antara 0 sampai 100.";
    } else {

        $nilaiAkhir = hitungNilaiAkhir(
            (float) $tugas,
            (float) $uts,
            (float) $uas
        );

        $grade = tentukanGrade($nilaiAkhir);
        $status = tentukanStatus($nilaiAkhir);

        $hasil = true;
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penghitung Nilai Mahasiswa</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2, h3 {
            text-align: center;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .hasil {
            margin-top: 25px;
            padding: 15px;
            background: #eff6ff;
            border-radius: 8px;
        }

        .error {
            margin-top: 15px;
            color: red;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Penghitung Nilai Mahasiswa</h2>

    <form method="POST">

        <label>Nama Mahasiswa</label>
        <input type="text" name="nama"
            value="<?= htmlspecialchars($nama) ?>" required>

        <label>NIM</label>
        <input type="text" name="nim"
            value="<?= htmlspecialchars($nim) ?>" required>

        <label>Nilai Tugas</label>
        <input type="number" name="tugas"
            min="0" max="100" step="any"
            value="<?= htmlspecialchars((string)$tugas) ?>" required>

        <label>Nilai UTS</label>
        <input type="number" name="uts"
            min="0" max="100" step="any"
            value="<?= htmlspecialchars((string)$uts) ?>" required>

        <label>Nilai UAS</label>
        <input type="number" name="uas"
            min="0" max="100" step="any"
            value="<?= htmlspecialchars((string)$uas) ?>" required>

        <button type="submit">Hitung Nilai</button>

    </form>

    <?php if ($pesanError != ""): ?>
        <p class="error"><?= htmlspecialchars($pesanError) ?></p>
    <?php endif; ?>

    <?php if ($hasil): ?>

        <div class="hasil">

            <h3>Hasil Perhitungan</h3>

            <p>Nama: <?= htmlspecialchars($nama) ?></p>
            <p>NIM: <?= htmlspecialchars($nim) ?></p>
            <p>Nilai Tugas: <?= $tugas ?></p>
            <p>Nilai UTS: <?= $uts ?></p>
            <p>Nilai UAS: <?= $uas ?></p>

            <hr>

            <p>Nilai Akhir: <?= round($nilaiAkhir, 2) ?></p>
            <p>Grade: <?= $grade ?></p>
            <p>Status: <?= $status ?></p>

        </div>

    <?php endif; ?>

</div>

</body>
</html>
