<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Multiplicaciones</title>

    <style>
        body {
            font-family: Arial;
            background-color: #C1DCFF;
            text-align: center;
        }

        table {
            margin: auto;
            border-collapse: collapse;
        }

        td {
            border: 1px solid black;
            padding: 10px;
        }

        input {
            padding: 8px;
            margin: 5px;
        }

        input[type="submit"] {
            background-color: #0571FF;
            color: white;
            border: none;
        }
    </style>
</head>
<body>

<h2>Tablas de Multiplicar</h2>

<form method="post">
    <label>Digita el número:</label>
    <input type="number" name="numero" required>
    <input type="submit" value="Calcular">
</form>

<?php
    
    //Al momento de que el ususario digita el numero y preciona el boton, se ejecuta
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tabla = $_POST["numero"];

    //Muestra el mensaje junto al numero de la tabla que se va a mostrar
    echo "<h3>Tabla del número $tabla</h3>";

    echo "<table>";

    $contador = 1;

    //Se crea 5 filas que tendran 5 columnas, continua permitiendo realizar las multiplicaciones, va iniciando en 1 y de uno a uno llega hasta el limite, en este caso 5.
    //Finaliza mostrando la tabla completa.
    for ($fila = 1; $fila <= 5; $fila++) {
        echo "<tr>";

        for ($col = 1; $col <= 5; $col++) {
            $resultado = $tabla * $contador;
            echo "<td>$tabla x $contador = $resultado</td>";
            $contador++;
        }

        echo "</tr>";
    }

    echo "</table>";
}
?>

</body>
</html>