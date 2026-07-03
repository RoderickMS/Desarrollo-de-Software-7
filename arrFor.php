<?php
$productos = [
    "disco SSD", "Memoria RAM" , "IPAD"
    ];
    $num_prod = count($productos);
    for ($i = 0; $i < $num_prod; $i++) {
        echo "Producto: " . $productos[$i] . "<br>";
    }
?>