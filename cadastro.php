<?php 
// Ativa a exibição de erros para caso falte alguma coluna no banco
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include_once('config.php');

if(isset($_POST['submit'])) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $senha = $_POST['senha'];
    $confirmarSenha = $_POST['confirmar-senha']; 
    $sexo = $_POST['sexo'];
    
    $data_nasc = isset($_POST['data_nasc']) ? $_POST['data_nasc'] : '';
    $cidade = isset($_POST['cidade']) ? $_POST['cidade'] : '';
    $estado = isset($_POST['estado']) ? $_POST['estado'] : '';
    $endereço = isset($_POST['endereço']) ? $_POST['endereço'] : '';

    // Validação de senha idêntica
    if ($senha !== $confirmarSenha) {
        echo "<script>alert('Erro: As senhas não coincidem!'); window.history.back();</script>";
        exit;
    }
    $senha = password_hash($senha, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios
(nome, email, telefone, senha, sexo, data_nasc, cidade, estado, endereco)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "sssssssss",
    $nome,
    $email,
    $telefone,
    $senha,
    $sexo,
    $data_nasc,
    $cidade,
    $estado,
    $endereco
);

$resultado = mysqli_stmt_execute($stmt);

if ($resultado) {
    mysqli_stmt_close($stmt);
    header("Location: index.html");
    exit;
} else {
    die("Erro: " . mysqli_error($conexao));
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assents/css/cadastro.css">
</head>
<body>
    <main class="container">
        <form action="cadastro.php" method="POST">
        <h1>Cadastro de Usuário</h1>

        <!--campo de nome-->
        <div class="input-box">
        <input placeholder="Nome" type="text" name="nome" required>
        <label for="nome">Nome</label>
        </div>
        <br>

        <!--campo de email-->
        <div class="input-box">
        <input placeholder="Email" type="email" name="email" required>
        <label for="email">Email</label>
        </div>
        <br>

        <!--campo de telefone-->
            <div class="input-box">
        <input placeholder="Telefone" type="tel" name="telefone" maxlength="15" onkeyup="handlePhone(event)" placeholder="(XX) XXXXX-XXXX">
        <label for="telefone">Telefone</label>
        </div>
        <br>

        <!--campo de senha-->
        <div class="input-box">
            <input placeholder="Crie uma Senha" type="password" name="senha" required>
            <label for="senha">Senha</label>
        </div>
        <br>

        <!--campo de confirmar senha-->
        <div class="input-box">
            <input placeholder="Confirme a Senha" type="password" id="confirmar-senha" name="confirmar-senha" required>
            <label for="confirmar-senha">Confirmar Senha</label>
        </div>
        <br>

        <!--campo de sexo/genero-->
        <div class="sexo-box">

    <label>Sexo</label>
    <br>

    <div class="opcoes">

        <label>
            <input type="radio" name="sexo" value="masculino">
            Masculino
        </label>

        <label>
            <input type="radio" name="sexo" value="feminino">
            Feminino
        </label>

        <label>
            <input type="radio" name="sexo" value="outro">
            Outro
        </label>

    </div>

</div>
        <br>

        <!--campo de data de nascimento-->
        <div class="input-box">
        <input placeholder="Data de Nascimento" type="date" name="data_nasc" required>
        <label for="data_nasc">Data de Nascimento</label>
        </div>
        <br>

        <!--campo de endereço = cidade-->
        <div class="input-box">
        <input placeholder="Cidade" type="text" name="cidade" required>
        <label for="cidade">Cidade</label>
        </div>
        <br>

        <!--campo de endereço = estado-->
        <div class="input-box">
        <input placeholder="Estado" type="text" name="estado" required>
        <label for="estado">Estado</label>
        </div>
        <br>

        <!--campo de endereço-->
        <div class="input-box">
        <input placeholder="Endereço" type="text" name="endereço" required>
        <label for="endereco">Endereço</label>
        </div>
        <br><br>

        <!--campo de enviar-->
        <div class="input-box">
        <input type="submit" name="submit" id="submit" value="Criar Conta">
        </div>

        </form>
    </main>

    <script src="assents/javascript/script.js"></script>
</body>
</html>