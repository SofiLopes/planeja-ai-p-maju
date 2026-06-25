<?php
require_once 'includes/autentica.php';
require_once 'includes/conexao.php';

$mensagens = [
    'adicionada' => 'Tarefa adicionada com sucesso.',
    'excluida' => 'Tarefa excluída com sucesso.',
];
$codigoMensagem = $_GET['mensagem'] ?? '';
$mensagem = $mensagens[$codigoMensagem] ?? '';

// Busca somente tarefas pertencentes ao usuario logado.
$sql = 'SELECT id, titulo, prazo, observacao
        FROM tarefas
        WHERE usuario_id = :usuario_id
        ORDER BY prazo ASC, id DESC';
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':usuario_id', $_SESSION['usuario_id'], PDO::PARAM_INT);
$stmt->execute();
$tarefas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planeja Ai - Tarefas</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="topo">
        <a href="tarefas.php" class="topo-logo-link">
            <img src="imagens/logo.png" alt="Logo Planeja Ai" class="logo-topo">
        </a>
        <nav>
            <span>Usuário: <?= htmlspecialchars($_SESSION['usuario_nome']) ?></span>
            <a class="botao secundario" href="logout.php">Sair</a>
        </nav>
    </header>

    <main class="conteudo">
        <section class="cabecalho-pagina">
            <div>
                <h1>Tarefas</h1>
                <p>Organize seus prazos e observações pessoais.</p>
            </div>
            <a class="botao" href="nova_tarefa.php">Nova tarefa</a>
        </section>

        <?php if ($mensagem !== ''): ?>
            <p class="mensagem sucesso"><?= htmlspecialchars($mensagem) ?></p>
        <?php endif; ?>

        <section class="painel">
            <?php if (count($tarefas) === 0): ?>
                <p class="vazio">Nenhuma tarefa cadastrada ainda.</p>
            <?php else: ?>
                <table class="tabela-tarefas">
                    <thead>
                        <tr>
                            <th>Tarefas</th>
                            <th>Prazo</th>
                            <th>Observação</th>
                            <th>Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tarefas as $tarefa): ?>
                            <tr>
                                <td><?= htmlspecialchars($tarefa['titulo']) ?></td>
                                <td><?= date('d/m/Y', strtotime($tarefa['prazo'])) ?></td>
                                <td><?= nl2br(htmlspecialchars($tarefa['observacao'] ?? '')) ?></td>
                                <td>
                                    <form method="post" action="excluir_tarefa.php" class="form-excluir">
                                        <input type="hidden" name="id" value="<?= (int) $tarefa['id'] ?>">
                                        <button type="submit" class="botao perigo">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>

    <script src="assets/js/validacao.js"></script>
</body>
</html>
