<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Dashboard - Sistema de Estoque</h1>

<a href="produtos.php">Produtos</a> |
<a href="categorias.php">Categorias</a> |
<a href="movimentacoes.php">Movimentações</a> |
<a href="logout.php">Sair</a>

</body>
</html>
