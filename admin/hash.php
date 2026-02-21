<?php
$senha = "senha123";
$senhaHash = password_hash($senha, PASSWORD_DEFAULT);
echo $senhaHash;
?>