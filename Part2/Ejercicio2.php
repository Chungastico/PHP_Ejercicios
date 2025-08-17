<?php
function calcularCostoLlamada($clave, $minutos) {

    $precios = [
        12 => 2.00,  
        15 => 2.20,  
        18 => 4.50,  
        19 => 3.50,  
        23 => 6.00, 
        25 => 6.00, 
        29 => 5.00  
    ];

    if (!isset($precios[$clave])) {
        echo "Clave inválida.\n";
        return;
    }

    $costo = $minutos * $precios[$clave];

    if ($minutos < 30) {
        $costo = $costo * 0.90; 
    }

    echo "Clave: $clave\n";
    echo "Minutos: $minutos\n";
    echo "Costo total: $" . number_format($costo, 2) . "\n";
}


calcularCostoLlamada(19, 20); // Europa con 20 minutos
?>
