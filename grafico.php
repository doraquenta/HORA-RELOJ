<?php
$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $hora = (int) $_POST["hora"];
    $minuto = (int) $_POST["minuto"];

    $hora_espejo = 12 - $hora;
    $minuto_espejo = 60 - $minuto;

    if ($minuto != 0) {
        $hora_espejo -= 1;
    }

    if ($minuto_espejo == 60) {
        $minuto_espejo = 0;
    }

    if ($hora_espejo == 0) {
        $hora_espejo = 12;
    }

    $resultado = sprintf("%02d:%02d", $hora_espejo, $minuto_espejo);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reloj Espejo</title>
   <link rel="stylesheet" href="reloj.css">
</head>
<body>

<div class="contenedor">
    <h2>Reloj Espejo</h2>

    <form method="post">
        <input type="number" name="hora" placeholder="Hora" min="0" max="11" required><br>
        <input type="number" name="minuto" placeholder="Minuto" min="0" max="59" required><br>
        <input type="submit" value="Calcular">
    </form>

    <div class="resultado">
        <input type="text" value="<?php echo $resultado; ?>" placeholder="Resultado" readonly>
    </div>
</div>

</body>
</html>
