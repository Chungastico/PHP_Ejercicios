<?php
// Array de ejemplo
$numeros = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];

$suma = 0;

foreach ($numeros as $num) {
    if ($num % 2 == 0) { 
        $suma += $num;
    }
}

echo "La suma de los números pares es: " . $suma;
?>
