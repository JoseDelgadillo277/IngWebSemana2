<?php

$num = $_POST['num'];

$a = 0;
$b = 1;

echo "<h2>Serie Fibonacci</h2>";

for ($i = 0; $i < $num; $i++) {
    echo $a . " ";
    $temp = $a + $b;
    $a = $b;
    $b = $temp;
}

echo "<br><br><a href='index.php'>Volver</a>";

?>