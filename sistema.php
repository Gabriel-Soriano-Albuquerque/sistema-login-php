<?php
     session_start();

     if (!isset($_SESSION['id'])) {
    header("Location: index.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem | GN</title>
    <link rel="stylesheet" href="assents/css/sistema.css">
</head>
<body>

<div class="container">

    <div class="card-dashboard">

        <div class="topo">

            <h2>Sistema GN</h2>

            <a href="sair.php" class="btn-sair">Sair</a>

        </div>

        <div class="conteudo">

            <h1>
                Bem-vindo,
                <?php echo htmlspecialchars($_SESSION['nome']); ?>!
            </h1>

            <p class="descricao">
                Você realizou o login com sucesso.
            </p>

            <div class="cards">

                <div class="card">
                    <h3>🔒 Login Seguro</h3>
                    <p>Autenticação utilizando PHP, sessões e banco de dados.</p>
                </div>

                <div class="card">
                    <h3>👤 Cadastro</h3>
                    <p>Cadastro completo com validações e criptografia de senha.</p>
                </div>

                <div class="card">
                    <h3>💾 Banco de Dados</h3>
                    <p>Integração com MySQL utilizando mysqli.</p>
                </div>

                <div class="card">
                    <h3>⚙ Tecnologias</h3>
                    <p>PHP • MySQL • HTML • CSS • JavaScript</p>
                </div>

            </div>

            <footer>

                Desenvolvido por <strong>Gabriel Soriano Albuquerque</strong>

            </footer>

        </div>

    </div>

</div>

</body>
</html>