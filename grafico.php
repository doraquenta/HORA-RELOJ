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
    <style>
        body {
            font-family: Arial;
            background-color: #f2f2f2;
        }

        .contenedor {
            width: 300px;
            margin: 100px auto;
            padding: 20px;
            background-color: #4CAF50;
            border-radius: 10px;
            color: white;
            text-align: center;
        }

        input[type="number"], input[type="text"] {
            width: 80%;
            padding: 5px;
            margin: 5px;
            border-radius: 5px;
            border: none;
            text-align: center;
        }

        input[type="submit"] {
            padding: 8px 15px;
            background-color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .resultado {
            margin-top: 15px;
        }
    </style>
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
