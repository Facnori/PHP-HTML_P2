<?php

// En esta parte al ser la primera vez jugando crea el numero a adivinar e inicia con cero intentos y 
// si ya a iniciado, se mantiene el nuemro a adivinar y sigue contando los intentos 
$aleatorio = isset($_POST['aleatorio']) ? (int)$_POST['aleatorio'] : rand(1, 100);
$intentos = isset($_POST['intentos']) ? (int)$_POST['intentos'] : 0;
$mensaje = "";

// Al momento de enviar el numero se procesa
if (isset($_POST['numero'])) {
    $numero = (int)$_POST['numero'];
    $intentos++;

    if ($numero < $aleatorio) {
        $mensaje = "El número es mayor";
    } elseif ($numero > $aleatorio) {
        $mensaje = "El número es menor";
    } else {
        $mensaje = "!Lo lograste en $intentos intentos!";
        
        // Al momento de ganar inicia otra vez
        $aleatorio = rand(1, 100);
        $intentos = 0;
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Juego del número secreto</title>
</head>
<body>
     <style>
        body {
            font-family: "Lucida Console", "Courier New", monospace;
            background-color: #FFE2E2;
            text-align: center;
        }

        table {
            margin: auto;
            border-collapse: collapse;
        }
        input {
            padding: 8px;
            margin: 5px;
        }
        button {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            background: #E2FFFF;
            color: black;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #B3FFFF;
        }
    </style>

<h1>Adivina el número</h1>

<!--Permite visualizar los mensajes-->
<p><?php echo $mensaje; ?></p>

<form method="POST">
    <input type="number" name="numero" required>

<!--Esta parte e importante ya que guarda el numero y los intentos-->
    <input type="hidden" name="aleatorio" value="<?php echo $aleatorio; ?>">
    <input type="hidden" name="intentos" value="<?php echo $intentos; ?>">

    <button type="submit">Intentar</button>
</form>

</body>
</html>