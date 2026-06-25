<?php
require_once 'includes/autentica.php';
require_once 'includes/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: tarefas.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);

if ($id > 0) {
    // O usuario_id no WHERE impede excluir tarefa de outro usuario.
    $sql = 'DELETE FROM tarefas WHERE id = :id AND usuario_id = :usuario_id';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->bindValue(':usuario_id', $_SESSION['usuario_id'], PDO::PARAM_INT);
    $stmt->execute();
}

header('Location: tarefas.php?mensagem=excluida');
exit;
