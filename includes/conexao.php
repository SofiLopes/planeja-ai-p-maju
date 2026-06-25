<?php
// Arquivo central de conexao com o banco de dados.
// Todas as paginas PHP incluem este arquivo quando precisam acessar MySQL.

$host = 'localhost';
$dbname = 'planeja_ai';
$usuarioBanco = 'root';
$senhaBanco = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $usuarioBanco,
        $senhaBanco
    );

    // Faz o PDO lancar excecoes quando houver erro de SQL.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $erro) {
    die('Erro ao conectar com o banco de dados.');
}
