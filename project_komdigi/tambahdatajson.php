<?php
// Ambil data JSON yang ada
$jsonstring = file_get_contents("tes.json");

// Decode JSON menjadi array asosiatif
$arrsiswa = json_decode($jsonstring, true);

// Jika file kosong atau belum ada data, buat array kosong
if (!is_array($arrsiswa)) {
    $arrsiswa = [];
}

// Data siswa baru yang ingin ditambahkan
$siswa = array(
    "nama" => "dodi",
    "nilai" => 9
);

// Tambahkan data baru ke array
array_push($arrsiswa, $siswa);

// Encode kembali ke JSON dengan format rapi
$jsonstring = json_encode($arrsiswa, JSON_PRETTY_PRINT);

// Simpan kembali ke file tes.json
file_put_contents("tes.json", $jsonstring);

echo " Data berhasil ditambahkan ke tes.json";
?>
