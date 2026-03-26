<?php

$num = $_POST['num'];

$resultado = 1;

if ($num < 0) {
    echo "No existe factorial de números negativos";
} else {
    for ($i = 1; $i <= $num; $i++) {
        $resultado *= $i;
    }

    echo "<h2>Resultado</h2>";
    echo "Factorial de $num es: $resultado <br><br>";
}

echo "<a href='index.php'>Volver</a>";

?>