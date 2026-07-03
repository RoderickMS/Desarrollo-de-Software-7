<?php

$pasteleria = [
    "Cinnamon Rolls" => "1.25$",
    "mamallena" => "0.75$",
    "Torta de Chocolate" => "3.50$",
    "Empanada de piña" => "0.50$"

];


foreach ($pasteleria as $pastel => $precio) {
    echo "Lleva un " .  $pastel . " por solo: " . $precio . "<br><br>";
}


?>