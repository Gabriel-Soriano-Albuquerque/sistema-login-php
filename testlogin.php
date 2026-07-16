<?php
session_start();
include_once("config.php");

if (isset($_POST['submit'])) {

    $email = trim($_POST['email']);
$senha = trim($_POST['senha']);

$sql = "SELECT id, nome, email, senha
        FROM usuarios
        WHERE email = ?";

$stmt = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($stmt, "s", $email);

mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

if ($usuario = mysqli_fetch_assoc($resultado)) {

    if (password_verify($senha, $usuario['senha'])) {

    session_regenerate_id(true);

        $_SESSION['id'] = $usuario['id'];
        $_SESSION['nome'] = $usuario['nome'];
        $_SESSION['email'] = $usuario['email'];

        mysqli_stmt_close($stmt);

        header("Location: sistema.php");
        exit;
    }

}

mysqli_stmt_close($stmt);

$_SESSION['erro'] = "E-mail ou senha inválidos.";

header("Location: index.html");
exit;
}