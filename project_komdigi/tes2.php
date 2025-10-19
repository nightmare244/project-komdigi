<?php
if (isset($_POST["nilaiuts"]) && isset($_POST["nilaiuas"]) && isset($_POST["nilaitugas"]))
{
    $uts = $_POST["nilaiuts"];
    $uas = $_POST["nilaiuas"];
    $tugas = $_POST["nilaitugas"];
    if ($uts >=0 && $uts <=100 && $uas >=0 && $uas <=100 && $tugas >=0 && $tugas <=100)
    {
        $nilaiakhir = NilaiAkhir($uts, $uas, $tugas);
        echo "Nilai akhir anda adalah " . $nilaiakhir . "<br>";  
    } 
}
  $nilaiakhir = grade($nilaiakhir);
  echo "Grade anda adalah " . $nilaiakhir;


    switch ($nilaiakhir) {
        case ($nilaiakhir >= 85 && $nilaiakhir <= 100):
            echo "<br>Lulus dengan nilai baik";
            break;
        case ($nilaiakhir >= 70 && $nilaiakhir < 85):
            echo "<br>Lulus dengan nilai cukup";
            break;
        case ($nilaiakhir >= 55 && $nilaiakhir < 70):
            echo "<br>Lulus dengan nilai hampir cukup";
            break;
        case ($nilaiakhir >= 50 && $nilaiakhir < 55):
            echo "<br>Lulus dengan nilai kurang";
            break;
        default:
            echo "<br>Tidak Lulus";
            break;
    }
    
    function nilaivalid($nilai) {
        // validasi nilai antara 0 - 100
        return ($nilai >= 0 && $nilai <= 100);
    }
    function grade($nilaiakhir) {
        // menentukan grade nilai
         // mengembalikan nilai A, B, C, D, E
        if ($nilaiakhir >= 85 && $nilaiakhir <= 100) {
            return "A";
        } elseif ($nilaiakhir >= 70 && $nilaiakhir < 85) {
            return "B";
        } elseif ($nilaiakhir >= 55 && $nilaiakhir < 70) {
            return "C";
        } elseif ($nilaiakhir >= 50 && $nilaiakhir < 55) {
            return "D";
        } else {
            return "E";
        }
    }

    function NilaiAkhir ($uts, $uas, $tugas) {
         // menghitung nilai akhir

       $bobotuts = 40 / 100;
       $bobotuas = 40 / 100;
       $bobottugas = 20 / 100;
         return ($uts * $bobotuts) + ($uas * $bobotuas) + ($tugas * $bobottugas);
    }

    function avgarray($array) {
        // menghitung rata-rata nilai
        $total = 0;
        foreach ($array as $nilai) {
            $total += $nilai["nilai"];
        }
        return $total / count($array);
    }
    function jumlahlulus($data) {
        $total = 0;
        for( $i = 0; $i < count($data); $i++ ) {
            if (Lulus($data[$i]["nilai"])) {
                $total++;
            }
        }
        return $total;
    }
    function Lulus($nilai) {
        // menentukan nilai lulus atau tidak
        //mengembalikan nilai lulus atau tidak lulus
        return $nilai >= 60 ? "Lulus" : "Tidak Lulus";
    }
?>