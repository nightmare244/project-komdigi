<html>
    <table border="1" cellpadding="10" cellspacing="0">

<?php
//baris header
    echo"<tr>";
    echo "<td> * </td>";
    for ($i = 1; $i <=10; $i++ )
    {  
        echo "<td>$i</td>";
    } 
    echo "</tr>";
    //tabel
     for ($j = 1; $j <=10; $j++ ) 
        {
            echo "<tr>";
            echo "<th>$j</th>";
            for ($i = 1; $i <=10; $i++ ) 
            {
               echo "<td>";
               echo  $i * $j;
               echo "</td>";
            }
            echo "</tr>";
        } 
        


?>
</table>
</html>