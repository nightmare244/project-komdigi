<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator</title>
</head>

<body>
    <h1>Kalkulator Sederhana</h1>
    <form action="" method="get">
        <input type="number" name="angka1" placeholder="Masukkan angka pertama">
        <br>
        <input type="number" name="angka2" placeholder="Masukkan angka kedua">
        <br>
        <input type="submit" value="Hitung">
    </form>
    <hr>
    <?php
    if (isset($_GET['angka1']) && isset($_GET['angka2'])) {
        // Masukin input ke variable
        $angka1 = $_GET['angka1'];
        $angka2 = $_GET['angka2'];

        $penjumlahan = $angka1 + $angka2; // Penjumlahan
        $pengurangan = $angka1 - $angka2; // Pengurangan
        $perkalian = $angka1 * $angka2; // Perkalian
        if ($angka2 != 0) { // Cek pembagian dengan nol atau bukan
            $pembagian = $angka1 / $angka2;
            echo "Hasil Pembagian: " . $pembagian . "<br>";
        } else {
            echo "Pembagian dengan nol tidak diperbolehkan.<br>";
        }
        // Hasilnya
        echo "Hasil Penjumlahan: " . $penjumlahan . "<br>";
        echo "Hasil Pengurangan: " . $pengurangan . "<br>";
        echo "Hasil Perkalian: " . $perkalian . "<br>";
    }
    ?>
</body>

</html>