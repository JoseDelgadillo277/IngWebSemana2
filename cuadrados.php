<?php

$num1 = $_POST['num1'];
$num2 = $_POST['num2'];

$resultado = ($num1 * $num1) + ($num2 * $num2);

echo "<h2>Resultado</h2>";
echo "Suma de cuadrados: $resultado <br><br>";
echo "<a href='index.php'>Volver</a>";

?>