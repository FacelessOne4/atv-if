<?php
if($_POST){

$numero = $_POST['numero'];

if($numero>=10){

    echo "Número Positivo";

}else{
    
    echo "Número Negativo";
}
}
?>
 
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="#" method="post">
        <label for="">Digite um número</label>
        <input type="number" name="numero">
        <button type="submit">Verificar</button>
    </form>
</body>
</html>
 