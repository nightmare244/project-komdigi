<?php
$siswa = array(
    "nama" => "cecep",
    "nilai" => 4
);

echo "Nama : " . $siswa["nama"] . "<br>";
echo "Nilai : " . $siswa["nilai"] . "<br>";
foreach ($siswa as $key => $value) {
    echo "$key : $value <br>";
}
?>