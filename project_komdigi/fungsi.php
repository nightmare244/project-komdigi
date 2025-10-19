<?php
   
   function f($x)  #fungsi kuadrat
   {
       return 2 * $x + 3;
   }

   function kelilingpersegipanjang($pjg, $lbr) 
   {
       return 2 * ($pjg + $lbr);
   }

   function luastrapesium($a, $b, $t)  // menghitung luas trapesium
   {
       return ($a + $b) * $t / 2;    # $a = sisi sejajar atas, $b = sisi sejajar bawah, $t = tinggi
   }

     $pjg = 5;
     $lbr = 3;
        $keliling = kelilingpersegipanjang($pjg, $lbr);
        echo "Keliling persegi panjang adalah  $keliling <br>";

     $a = 8;
        $b = 12;
        $t = 5;
        $luas = luastrapesium($a, $b, $t);
        echo "Luas trapesium adalah $luas <br>";   


?>