<?php
$email = "contato@exemplo.com";
$dominio = substr($email, 8); // Pega tudo a partir do índice 8
echo $dominio;


$usuario = substr($email, 0, 7); // Pega 7 caracteres a partir do índice 0
echo $usuario;

