<?php
?>

<!DOCTYPE html>
<html>
<head>
    <title>Calculadora PHP</title>
</head>
<body>

<h2>Calculadora PHP - Jose</h2>

<!-- Multiplicación -->
<h3>Multiplicación</h3>
<form action="multiplicacion.php" method="POST">
    Número 1: <input type="number" name="num1" required><br>
    Número 2: <input type="number" name="num2" required><br>
    <button type="submit">Multiplicar</button>
</form>

<hr>

<!-- Suma de cuadrados -->
<h3>Suma de Cuadrados</h3>
<form action="cuadrados.php" method="POST">
    Número 1: <input type="number" name="num1" required><br>
    Número 2: <input type="number" name="num2" required><br>
    <button type="submit">Calcular</button>
</form>

<hr>

<!-- Factorial -->
<h3>Factorial</h3>
<form action="factorial.php" method="POST">
    Número: <input type="number" name="num" required><br>
    <button type="submit">Calcular</button>
</form>

<h3>Fibonacci</h3>
<form action="fibonacci.php" method="POST">
    Cantidad de términos: <input type="number" name="num" required><br>
    <button type="submit">Calcular</button>
</form>

</body>
</html>