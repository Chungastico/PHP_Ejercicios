<?php
function esPrimo($num) {
    if ($num <= 1) {
        return false; 
    }

    for ($i = 2; $i < $num; $i++) {
        if ($num % $i == 0) {
            return false;
        }
    }

    return true; 
}
for ($n = 1; $n <= 20; $n++) {
    if (esPrimo($n)) {
        echo "$n es primo\n";
    } else {
        echo "$n NO es primo\n";
    }
}
?>
