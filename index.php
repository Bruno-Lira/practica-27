<?php
$opcion = $_GET['opcion'] ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Menú de Prácticas PHP</title>

<style>
body {
    font-family: Arial;
    background: #f4f4f4;
    text-align: center;
}
h1 {
    background: #333;
    color: white;
    padding: 15px;
}
.menu a {
    margin: 10px;
    padding: 10px 15px;
    background: #007BFF;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}
.menu a:hover {
    background: #0056b3;
}
.contenido {
    margin-top: 20px;
    background: white;
    padding: 20px;
    width: 70%;
    margin: auto;
    border-radius: 10px;
}
</style>
</head>

<body>

<h1>Menú de Prácticas (PHP)</h1>

<div class="menu">
    <a href="?opcion=1">Fórmula General</a>
    <a href="?opcion=2">IMC</a>
    <a href="?opcion=3">Fecha</a>
    <a href="?opcion=4">Tablas 1-10</a>
    <a href="?opcion=5">Tablas Personalizadas</a>
</div>

<div class="contenido">

<?php

switch($opcion) {

case 1:
?>
<h2>Fórmula General</h2>
<form method="post">
a: <input name="a"><br><br>
b: <input name="b"><br><br>
c: <input name="c"><br><br>
<button type="submit" name="calcularFG">Calcular</button>
</form>

<?php
if (isset($_POST['calcularFG'])) {
    $a = $_POST['a'];
    $b = $_POST['b'];
    $c = $_POST['c'];

    $d = ($b*$b) - (4*$a*$c);

    if ($d < 0) {
        echo "<p>Sin solución real</p>";
    } else {
        $x1 = (-$b + sqrt($d)) / (2*$a);
        $x2 = (-$b - sqrt($d)) / (2*$a);

        echo "<p>x1 = $x1 <br> x2 = $x2</p>";
    }
}
break;

case 2:
?>
<h2>IMC</h2>
<form method="post">
Peso: <input name="peso"><br><br>
Estatura: <input name="estatura"><br><br>
<button type="submit" name="calcularIMC">Calcular</button>
</form>

<?php
if (isset($_POST['calcularIMC'])) {
    $peso = $_POST['peso'];
    $estatura = $_POST['estatura'];

    $imc = $peso / ($estatura * $estatura);

    if ($imc < 18.5) $estado = "Bajo peso";
    elseif ($imc < 24.9) $estado = "Normal";
    elseif ($imc < 29.9) $estado = "Sobrepeso";
    else $estado = "Obesidad";

    echo "<p>IMC: " . round($imc,2) . " - $estado</p>";
}
break;

case 3:
echo "<h2>Fecha Actual</h2>";

$dias = ["domingo","lunes","martes","miércoles","jueves","viernes","sábado"];
$meses = ["enero","febrero","marzo","abril","mayo","junio",
          "julio","agosto","septiembre","octubre","noviembre","diciembre"];

echo "<p>Hoy es " . $dias[date("w")] . " " . date("d") .
     " de " . $meses[date("n")-1] .
     " del año " . date("Y") . "</p>";

break;

case 4:
echo "<h2>Tablas del 1 al 10</h2>";

for ($i=1; $i<=10; $i++) {
    echo "<h4>Tabla del $i</h4>";
    for ($j=1; $j<=10; $j++) {
        echo "$i x $j = " . ($i*$j) . "<br>";
    }
}
break;

case 5:
?>
<h2>Tablas Personalizadas</h2>
<form method="post">
Número: <input name="numero"><br><br>
<button type="submit" name="generar">Generar</button>
</form>

<?php
if (isset($_POST['generar'])) {
    $n = $_POST['numero'];

    if ($n <= 0) {
        echo "<p>Número inválido</p>";
    } else {
        for ($i=1; $i<=$n; $i++) {
            echo "<h4>Tabla del $i</h4>";
            for ($j=1; $j<=10; $j++) {
                echo "$i x $j = " . ($i*$j) . "<br>";
            }
        }
    }
}
break;

default:
echo "<p>Selecciona una práctica</p>";
}

?>

</div>

</body>
</html>