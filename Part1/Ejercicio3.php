<?php
function esPalindromo($texto) {

    $texto = strtolower($texto);

    $texto = str_replace(' ', '', $texto);

    $invertido = strrev($texto);

    if ($texto === $invertido) {
        return true;
    } else {
        return false;
    }
}
$palabras = ["oso", "Ana", "Anita lava la tina", "Hola"];

foreach ($palabras as $palabra) {
    if (esPalindromo($palabra)) {
        echo "\"$palabra\" es palíndromo\n";
    } else {
        echo "\"$palabra\" NO es palíndromo\n";
    }
}
?>
