<?php
if (isset($_POST['email']) && isset($_POST['telefone'])) {
    $email = htmlspecialchars($_POST['email']);
    $telefone = htmlspecialchars($_POST['telefone']);
    echo "Email: $email <br> Telefone: $telefone";
}
?>
