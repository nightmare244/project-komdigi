<?php
$angka = 15;
$pembagi = 15;

echo"memeriksa apakah $angka habis dibagi $pembagi <br>";
for ($i = 1; $i <= $pembagi; $i++) {
    if ($angka % $i == 0) {
        echo "$angka tik $i <br>";
    } else {
        echo "$angka tok $i <br>";
    }
}

