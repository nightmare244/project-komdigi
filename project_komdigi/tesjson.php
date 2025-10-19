<?php
$siswa = array(
    array("nama" => "cecep", "nilai" => 6),
    array("nama" => "asep", "nilai" => 7),
    array("nama" => "tatang", "nilai" => 4),
    array("nama" => "oyat", "nilai" => 8),
    array("nama" => "taryana", "nilai" => 7)
);  
 $jsondata = json_encode($siswa);
  echo $jsondata;
  file_put_contents("tes.json", $jsondata);
  foreach ($siswa as $key1 => $kolomsiswa) {
      echo "$siswa $key1 : "; 
      foreach ($kolomsiswa as $key2 => $kolom) {
          echo $key2 . " = " . $kolom . ", ";
          echo "<br>";
      } 
  }
      
