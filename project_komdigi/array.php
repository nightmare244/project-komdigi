<html>
   
<?php

$nilai = array(6, 7, 4, 8, 7, 9, 5);    # penjelasan array
$siswa = array("Budi", "Caca", "Dodi", "Eka");    # penjelasan array
$lulus = 0;  # inisialisasi variabel penghitung lulus
echo "<table border='1' cellpadding='10' cellspacing='0'>";  #membuat tabel
echo "<tr><th>Nama</th> <th>Nilai</th> <th>Status</th></tr>";  #membuat header tabel
#perulangan untuk menampilkan isi array
for ($i = 0; $i < count($siswa); $i++) { #
    echo "<tr>";
    echo "<td>" . $siswa[$i] . "</td>";
    echo "<td>" . $nilai[$i] . "</td>";
    if ($nilai[$i] >= 6) {
        echo "<td>Lulus</td>";
        $lulus++;
    } else {
        echo "<td>Tidak Lulus</td>";
    }
    echo "</tr>";
}

echo "</table>";
?>
</table>
</html>