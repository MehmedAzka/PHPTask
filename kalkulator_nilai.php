<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Nilai</title>
</head>
<body>
    <form method="POST" action="">
        <label for="">Nilai Tugas:</label>
        <input type="number" name="tugas" required><br><br>
        <label for="">Nilai UTS:</label>
        <input type="number" name="uts" required><br><br>
        <label for="">Nilai UAS:</label>
        <input type="number" name="uas" required><br><br>
        <button type="submit" name="hitung">Hitung Nilai</button>
    </form>

    <?php
    if (isset($_POST['hitung'])) {
        $tugas = $_POST['tugas'];
        $uts = $_POST['uts'];
        $uas = $_POST['uas'];

        $nilai_akhir = ($tugas * 0.30) + ($uts * 0.30) + ($uas * 0.40);

        if ($nilai_akhir >= 80) {
            $nilai_huruf = 'A';
            $status = 'Lulus';
        } elseif ($nilai_akhir >= 60) {
            $nilai_huruf = 'B';
            $status = 'Lulus';
        } elseif ($nilai_akhir >= 40) {
            $nilai_huruf = 'C';
            $status = 'Tidak Lulus';
        } else {
            $nilai_huruf = 'D';
            $status = 'Tidak Lulus';
        }

        echo "<h3>Hasil hitung:</h3>";
        echo "Nilai Akhir: <b>$nilai_akhir</b><br>";
        echo "Nilai huruf: <b>$nilai_huruf</b><br>";
        echo "Status: <b>$status</b><br>";
    }
    ?>
</body>
</html>