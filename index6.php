<?php

if ($_POST) {

    $usuario = $_POST["usuario"];
    $senha = $_POST["senha"];

    if ($usuario == "admin" && $senha == "1234") {
        echo "Login realizado com sucesso.";
    } else {
        echo "Usuário ou senha inválidos.";
    }

}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>

<body>

    <form method="post">

        <label>Usuário:</label>
        <input type="text" name="usuario">

        <br><br>

        <label>Senha:</label>
        <input type="password" name="senha">

        <br><br>

        <button type="submit">Verificar</button>

    </form>

</body>

</html>