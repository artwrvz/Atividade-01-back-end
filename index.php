<?php 
echo "hello world <br>";
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $teste = $_POST["teste"]?? "";
    echo $teste . "<br>";
    $nome = $_POST["nome"]?? "";
    echo $nome . "<br>"; 
    $idade = $_POST["idade"]?? "";
    echo $idade . "<br>";
};    
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post"> 
<input type="text" name="teste" placeholder="Digite seu teste"> 
<input type="text" name="nome" placeholder="Digite seu nome">
<input type="number" name="idade" placeholder="Digite sua idade">
<button>
    enviar
</button>
    </form>
</body>
</html>