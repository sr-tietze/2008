<?php
if (isset($_GET['nome'])) {
    $nome = htmlspecialchars($_GET['nome']);
    echo "Bem-vindo, $nome!";
}
?>
