<?php

if($_POST){
$numero1 = $_POST['numero1'];
$numero2 = $_POST['numero2'];
$numero3 = $_POST['numero3'];
 
if ($numero1 >=7) {
   echo "Aprovado";
} else {
    if ($numero1 >=5) {
        echo"Recuperação";
    } else {
        echo"Reprovado";
    }
    
}

if ($numero2 >=7) {
   echo "Aprovado";
} else {
    if ($numero2 >=5) {
        echo"Recuperação";
    } else {
        echo"Reprovado";
    }
    
}

if ($numero3 >=7) {
   echo "Aprovado";
} else {
    if ($numero3 >=5) {
        echo"Recuperação";
    } else {
        echo"Reprovado";
    }
    
}

 
}
 
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Média do Aluno</title>
</head>
<body>

    <form action="" method="post">

        <label>Digite a primeira:</label>
        <input type="number" name="numero1" required>

        <br><br>

        <label>Digite a segundo nota:</label>
        <input type="number" name="numero2" required>

        <br><br>

                <label>Digite a terceira nota:</label>
        <input type="number" name="numero3" required>

        <br><br>

        <button type="submit">Verificar</button>

    </form>

</body>
</html>