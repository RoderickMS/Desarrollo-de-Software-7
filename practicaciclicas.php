<?php

$notas = [
    72, 85, 90, 68, 78
];

$minima = $notas[0];
$maxima = $notas[0];

foreach ($notas as $nota) {
    
    if ($nota < $minima) {
        $minima = $nota;
    }

    if ($nota > $maxima) {
        $maxima = $nota;
    }
}

echo "A nota mínima é: " . $minima . "<br>";
echo "A nota máxima é: " . $maxima;

?>
