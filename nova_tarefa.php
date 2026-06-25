<?php
require_once 'includes/autentica.php';
require_once 'includes/conexao.php';

$erro = '';
$titulo = '';
$prazo = '';
$observacao = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $prazo = trim($_POST['prazo'] ?? '');
    $observacao = trim($_POST['observacao'] ?? '');
    $dataPrazo = DateTime::createFromFormat('Y-m-d', $prazo);
    $hoje = new DateTime('today');

    if ($titulo === '' || $prazo === '') {
        $erro = 'Informe o título e o prazo da tarefa.';
    } elseif (!$dataPrazo || $dataPrazo->format('Y-m-d') !== $prazo) {
        $erro = 'Informe uma data válida.';
    } elseif ($dataPrazo < $hoje) {
        $erro = 'O prazo não pode ser anterior à data atual.';
    } else {
        // A tarefa e sempre gravada com o id do usuario que esta na sessao.
        $sql = 'INSERT INTO tarefas (usuario_id, titulo, prazo, observacao)
                VALUES (:usuario_id, :titulo, :prazo, :observacao)';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':usuario_id', $_SESSION['usuario_id'], PDO::PARAM_INT);
        $stmt->bindValue(':titulo', $titulo);
        $stmt->bindValue(':prazo', $prazo);
        $stmt->bindValue(':observacao', $observacao);
        $stmt->execute();

        header('Location: tarefas.php?mensagem=adicionada');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planeja Ai - Nova tarefa</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="topo">
        <p class="marca">Planeja Ai</p>
        <nav>
            <span>Usuário: <?= htmlspecialchars($_SESSION['usuario_nome']) ?></span>
            <a class="botao secundario" href="tarefas.php">Voltar</a>
        </nav>
    </header>

    <main class="conteudo estreito">
        <section class="painel">
            <h1>Nova tarefa</h1>

            <?php if ($erro !== ''): ?>
                <p class="mensagem erro"><?= htmlspecialchars($erro) ?></p>
            <?php endif; ?>

            <form method="post" action="nova_tarefa.php" class="formulario" id="form-tarefa">
                <label for="titulo">Título:</label>
                <input type="text" id="titulo" name="titulo" value="<?= htmlspecialchars($titulo) ?>" maxlength="150" required>

                <label for="prazo">Prazo:</label>
                <input type="date" id="prazo" name="prazo" value="<?= htmlspecialchars($prazo) ?>" required>

                <label for="observacao">Observação:</label>
                <textarea id="observacao" name="observacao" rows="5"><?= htmlspecialchars($observacao) ?></textarea>

                <div class="acoes-formulario">
                    <a class="botao secundario" href="tarefas.php">Cancelar</a>
                    <button type="submit">Adicionar</button>
                </div>
            </form>
        </section>
    </main>

    <script src="assets/js/validacao.js"></script>
</body>
</html>
