<?php
// Este arquivo protege paginas que so podem ser acessadas por usuario logado.

session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}
