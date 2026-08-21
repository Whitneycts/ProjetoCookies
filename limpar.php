<?php
    setcookie("cor_usuario", "", time()-3600);
    setcookie("usuario_idioma", "", time() -3600);
    header("Location: index.php");
    exit();

?>