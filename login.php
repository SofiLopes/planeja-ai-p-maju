<?php
session_start();
require_once 'includes/conexao.php';

if (isset($_SESSION['usuario_id'])) {
    header('Location: tarefas.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($usuario === '' || $senha === '') {
        $erro = 'Informe usuário e senha.';
    } else {
        // Consulta preparada evita injecao de SQL no login.
        $sql = 'SELECT id, nome, usuario, senha FROM usuarios WHERE usuario = :usuario';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':usuario', $usuario);
        $stmt->execute();
        $dadosUsuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($dadosUsuario && password_verify($senha, $dadosUsuario['senha'])) {
            session_regenerate_id(true);

            $_SESSION['usuario_id'] = $dadosUsuario['id'];
            $_SESSION['usuario_nome'] = $dadosUsuario['nome'];
            $_SESSION['usuario_login'] = $dadosUsuario['usuario'];

            header('Location: tarefas.php');
            exit;
        }

        $erro = 'Usuário ou senha inválidos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planeja Ai - Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="pagina-login">
    <main class="login-container">
        <section class="login-card">
            <p class="marca">Planeja Ai</p>
            <h1>Gerenciador de tarefas pessoais</h1>
            <p class="subtitulo-login">Login</p>

            <?php if ($erro !== ''): ?>
                <p class="mensagem erro"><?= htmlspecialchars($erro) ?></p>
            <?php endif; ?>

            <form method="post" action="login.php" class="formulario">
                <label for="usuario">Usuário:</label>
                <input type="text" id="usuario" name="usuario" maxlength="50" autocomplete="username" required>

                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" autocomplete="current-password" required>

                <button type="submit">Entrar</button>
            </form>

            <div class="links-login">
                <a href="#" data-indisponivel>Esqueci minha senha</a>
                <a href="#" data-indisponivel>Quero me cadastrar</a>
            </div>
        </section>
    </main>

    <script src="assets/js/validacao.js"></script>
</body>
</html>
