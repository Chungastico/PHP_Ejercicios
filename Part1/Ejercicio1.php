<?php
function generarFibonacci($n) {
    $a = 0; 
    $b = 1; 

    if ($n <= 0) {
        echo "No hay términos que mostrar";
        return;
    }

    echo $a . " ";
    if ($n == 1) {
        return;
    }

    echo $b . " ";
    for ($i = 3; $i <= $n; $i++) {
        $c = $a + $b;
        echo $c . " ";
        
        $a = $b;
        $b = $c;
    }
}

generarFibonacci(10);
?>
