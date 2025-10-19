<?php
    for ($i = 1; $i <= 20; $i = $i + 1) {   # perulangan dari 1 sampai 20
        if ($i % 3 == 0 && $i % 5 != 0) # jika i habis dibagi 3 dan tidak habis dibagi 5
        {
            echo "tik tok <br>";

        }
        else if ($i % 3 == 0)  # jika i habis dibagi 3
            {
                echo "tik <br>";
            }
            else if ($i % 5 == 0) # jika i habis dibagi 5
            {
                echo "tok <br>";
            }
            else 
            {
                echo "$i <br>";
            }

       
    }
    for ($i = 10; $i > 1; $i = $i - 1) {

        echo  $i . "<br>" ;        # menampilkan angka dari 10 sampai 1
    }
?>













