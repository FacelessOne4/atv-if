<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $numero1 = (float) $_POST["numero1"];
    $numero2 = (float) $_POST["numero2"];

    if ($numero1 > $numero2) {
        echo "O maior número é: $numero1";
    } elseif ($numero2 > $numero1) {
        echo "O maior número é: $numero2";
    } else {
        echo "Os números são iguais.";
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maior Número</title>
</head>
<body>

    <form action="" method="post">

        <label>Digite o primeiro número:</label>
        <input type="number" name="numero1" required>

        <br><br>

        <label>Digite o segundo número:</label>
        <input type="number" name="numero2" required>

        <br><br>

        <button type="submit">Verificar</button>

    </form>

</body>
</html>