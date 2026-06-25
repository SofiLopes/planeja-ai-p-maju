<?php
// Porta de entrada do sistema: decide para onde o usuario deve ir.

session_start();

if (isset($_SESSION['usuario_id'])) {
    header('Location: tarefas.php');
    exit;
}

header('Location: login.php');
exit;
