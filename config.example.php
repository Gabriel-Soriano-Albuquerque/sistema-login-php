<?php

$db_host = "127.0.0.1";
$db_user = "root";
$db_password = "SUA_SENHA_AQUI";
$db_name = "formulario-login";
$db_port = 3307; // Altere para a porta do seu MySQL

$conexao = mysqli_connect(
    $db_host,
    $db_user,
    $db_password,
    $db_name,
    $db_port
);

if (!$conexao) {
    die("Erro ao conectar ao banco de dados: " . mysqli_connect_error());
}