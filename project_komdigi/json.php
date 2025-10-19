<?php
$json = file_get_contents("tes.json");
echo $json . "<br>";

$jsondata = json_decode($json, true);  //json to data array
foreach ($jsondata as $key => $value) {
    foreach ($value as $key2 => $value2) {
        echo "$key2 : $value2 <br>";
    }
}

?>