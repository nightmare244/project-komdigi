<?php
/*
function sayhello() {
    echo "Hello";
}
function sayhello2($nama) {
    echo "Hello, $nama";
}
sayhello2("John");
*/
/*
function p(&$a)  //fungsi pass by reference dengan & jika pass by value tidak perlu &
{
    echo"Nilai a adalah pemanggilan prosedur 
    : $a <br>";
    $a = $a + 2;
    echo "Nilai a setelah ditambah 2 adalah : $a <br>";
}
$c = 5;
p($c);  */  //memanggil prosedur


function p(&$a)  //fungsi pass by reference dengan & jika pass by value tidak perlu &
{
    echo"Nilai a adalah pemanggilan prosedur 
    : $a <br>";
    $a = $a + 2;
    echo "Nilai a setelah ditambah 2 adalah : $a <br>";
}
  function luastrapesium($a, $b, $t, $l)  // menghitung luas trapesium
   {
       $l = ($a + $b) * $t / 2;    # $a = sisi sejajar atas, $b = sisi sejajar bawah, $t = tinggi
   }

     $a = 8;
        $b = 12;
        $t = 5;
        $luas = luastrapesium($a, $b, $t , $l);

        echo "Luas trapesium adalah $luas;
        
?>