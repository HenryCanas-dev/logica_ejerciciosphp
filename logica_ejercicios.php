<?php
//Actividad 3: Ejercicios de lógica con estructuras de datos en PHP
// Ejecutar en localhost: http://localhost/LogicaPHP/logica_ejercicios.php

// Ejercicio 1: Lista Invertida
function listaInvertida($numeros) {
    $invertido = array_reverse($numeros);
    return $invertido;
}

// Ejercicio 2: Suma de Números Pares
function sumaNumerosPares($numeros) {
    $suma = 0;
    foreach ($numeros as $num) {
        if ($num % 2 == 0) {
            $suma += $num;
        }
    }
    return $suma;
}

// Ejercicio 3: Frecuencia de Caracteres
function frecuenciaCaracteres($cadena) {
    $frecuencias = [];
    $caracteres = str_split(strtolower($cadena)); // Ignorar mayúsculas/minúsculas
    foreach ($caracteres as $char) {
        if (isset($frecuencias[$char])) {
            $frecuencias[$char]++;
        } else {
            $frecuencias[$char] = 1;
        }
    }
    return $frecuencias;
}

// Ejercicio 4: Pirámide de Asteriscos
function imprimirPiramide($altura) {
    $resultado = '';
    for ($fila = 1; $fila <= $altura; $fila++) {
        //  centrar
        for ($espacio = 1; $espacio <= $altura - $fila; $espacio++) {
            $resultado .= '&nbsp;'; // Espacio en HTML
        }
        // Asteriscos
        for ($asterisco = 1; $asterisco <= (2 * $fila - 1); $asterisco++) {
            $resultado .= '*';
        }
        $resultado .= '<br>'; // Salto de línea en HTML
    }
    return $resultado;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicios de Lógica en PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f4f4f4;
        }
        .ejercicio {
            background-color: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
        }
        pre {
            background-color: #eee;
            padding: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <h1>Ejercicios de Lógica con Estructuras de Datos en PHP</h1>

    <!-- Ejercicio 1: Lista Invertida -->
    <div class="ejercicio">
        <h2>Ejercicio 1: Lista Invertida</h2>
        <?php
        $numeros = [5, 6, 7, 8, 9];
        $invertido = listaInvertida($numeros);
        echo "<p>Array original: " . implode(", ", $numeros) . "</p>";
        echo "<p>Array invertido: " . implode(", ", $invertido) . "</p>";
        ?>
    </div>

    <!-- Ejercicio 2: Suma de Números Pares -->
    <div class="ejercicio">
        <h2>Ejercicio 2: Suma de Números Pares</h2>
        <?php
        $numeros = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
        $suma = sumaNumerosPares($numeros);
        echo "<p>Array: " . implode(", ", $numeros) . "</p>";
        echo "<p>Suma de números pares: $suma</p>";
        ?>
    </div>

    <!-- Ejercicio 3: Frecuencia de Caracteres -->
    <div class="ejercicio">
        <h2>Ejercicio 3: Frecuencia de Caracteres</h2>
        <?php
        $cadena = "Logica Kodigo";
        $frecuencias = frecuenciaCaracteres($cadena);
        echo "<p>Cadena: $cadena</p>";
        echo "<pre>" . json_encode($frecuencias, JSON_PRETTY_PRINT) . "</pre>";
        ?>
    </div>

    <!-- Ejercicio 4: Pirámide de Asteriscos -->
    <div class="ejercicio">
        <h2>Ejercicio 4: Pirámide de Asteriscos</h2>
        <pre><?php echo imprimirPiramide(5); ?></pre>
    </div>
</body>
</html>