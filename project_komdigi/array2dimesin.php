<?php
// --- Ambil data dari JSON (fallback ke array default jika gagal) ---
$json = @file_get_contents("tes.json");
$dataJson = $json ? json_decode($json, true) : null;

if (is_array($dataJson) && !empty($dataJson)) {
    $siswa = $dataJson; // gunakan data dari JSON
} else {
    // fallback data default
    $siswa = array(
        array("nama" => "cecep",   "nilai" => 6),
        array("nama" => "asep",    "nilai" => 7),
        array("nama" => "tatang",  "nilai" => 4),
        array("nama" => "oyat",    "nilai" => 8),
        array("nama" => "taryana", "nilai" => 7)
    );
}

// --- Tampilkan isi array siswa (cara 1: nested foreach yang rapi) ---
foreach ($siswa as $key1 => $kolomsiswa) {
    echo "Siswa " . ($key1 + 1) . ": ";
    $pairs = [];
    foreach ($kolomsiswa as $key2 => $kolom) {
        // htmlspecialchars untuk keamanan output HTML
        $pairs[] = $key2 . " = " . htmlspecialchars((string)$kolom, ENT_QUOTES, 'UTF-8');
    }
    echo implode(", ", $pairs);
    echo "<br>";
}

// --- Hitung total & rata-rata (by reference) ---
Hitungtotalratarata($siswa, $total, $avg);
echo "Total nilai: " . $total . "<br>";
echo "Rata-rata nilai: " . $avg . "<br>";

// --- Hitung jumlah lulus / tidak lulus ---
$nlulus = jumlahlulus($siswa);
$ntidak = count($siswa) - $nlulus;

echo "Jumlah siswa yang lulus: $nlulus <br>";
echo "Jumlah siswa yang tidak lulus: $ntidak <br>";

// --- Cetak tabel ---
echo "<h3>Daftar Siswa</h3>";
cetaktabel($siswa);

/* ---------- fungsi-fungsi ---------- */
function avg_nilai($siswa) {
    if (count($siswa) === 0) return 0;
    $total = 0;
    for ($i = 0; $i < count($siswa); $i++) {
        $total += (float)$siswa[$i]["nilai"];
    }
    return $total / count($siswa);
}

function jumlahlulus($siswa) {
    $lulus = 0;
    for ($i = 0; $i < count($siswa); $i++) {
        if ((float)$siswa[$i]["nilai"] >= 6) {
            $lulus++;
        }
    }
    return $lulus;
}

function cetaktabel($siswa) {
    echo "<table border='1' cellpadding='10' cellspacing='0'>";
    echo "<tr><th>No</th><th>Nama</th><th>Nilai</th><th>Status</th></tr>";
    for ($i = 0; $i < count($siswa); $i++) {
        $nama  = htmlspecialchars((string)$siswa[$i]["nama"], ENT_QUOTES, 'UTF-8');
        $nilai = (float)$siswa[$i]["nilai"];
        $status = ($nilai >= 6) ? "Lulus" : "Tidak Lulus";
        echo "<tr>";
        echo "<td>" . ($i + 1) . "</td>";
        echo "<td>" . $nama . "</td>";
        echo "<td>" . $nilai . "</td>";
        echo "<td>" . $status . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

function Hitungtotalratarata($arr, &$total, &$rata2) {
    $jumlah = count($arr);
    if ($jumlah === 0) {
        $total = 0;
        $rata2 = 0;
        return;
    }
    $total = 0;
    for ($i = 0; $i < $jumlah; $i++) {
        $total += (float)$arr[$i]["nilai"];
    }
    $rata2 = $total / $jumlah;
}
?>
