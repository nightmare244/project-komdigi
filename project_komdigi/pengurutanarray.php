<?php
$arr = [3, 5, 1, 4, 2];
sort($arr); // Mengurutkan array secara ascending
for ($i = 0; $i < count($arr); $i++) {
    echo $arr[$i] . " ";
}

rsort($arr); // Mengurutkan array secara descending
echo "<br>Pengurutan terbesar ke terkecil: <br>";
for ($i = 0; $i < count($arr); $i++) {
    echo $arr[$i] . " ";
}
?>
