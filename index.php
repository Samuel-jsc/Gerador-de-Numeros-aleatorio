<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desafio 02</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="conteiner">
        <h1>Sorteio de Número aleatório</h1>
        <div class="textphp">
            <?php
            $numero = rand(0,120);
            echo "Esse é o numero gerado $numero"
            ?>
        </div>
        <form method="$_POST">
        <input type="submit" value="Gerar outro">
        </form>
    </div>
</body>
</html>