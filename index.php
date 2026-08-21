<?php

    if($_SERVER["REQUEST_METHOD"]=="POST")
    {
        setcookie("cor_usuario", $_POST["cor"], time() + 3600);
        setcookie("usuario_idioma", $_POST["idioma"], time() + 3600);
        header("Location: index.php");
        exit();
        
    }

    $cor_fundo = isset($_COOKIE["cor_usuario"]) ? $_COOKIE["cor_usuario"] : "FFFFFF";





?>

<html>
    <head>
        <title>Página Inicial</title>
        <meta charset="UTF-8">
    </head>
    <body style="background-color: <?php echo $cor_fundo ?> ">
        <h2>Bem-vindo!</h2>
        <form method="POST">
            <label for="cor">Selecione a cor desejada: </label>
            <input type="color" name="cor" id="cor" value="<?php echo $cor_fundo ?>">
            <br><br>
            <select name="idioma">
                <option value="pt-br">Português</option>
                <option value="en">English</option>
            </select>
            <button type="submit">Selecionar</button>
        </form>

        <a href="limpar.php">Restaurar</a>
    </body>
</html>