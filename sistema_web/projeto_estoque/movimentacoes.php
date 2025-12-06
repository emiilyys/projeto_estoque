<?php
include "conexao.php";

$produtos = mysqli_query($conn, "SELECT * FROM produtos");

if (isset($_POST["produto"])) {

    $produto = $_POST["produto"];
    $tipo = $_POST["tipo"];
    $quant = $_POST["quantidade"];

    mysqli_query($conn,
        "INSERT INTO movimentacoes (id_produto, tipo, quantidade, data_movimentacao)
        VALUES ($produto, '$tipo', $quant, NOW())"
    );

    if ($tipo == "entrada") {
        mysqli_query($conn, "UPDATE produtos SET quantidade = quantidade + $quant WHERE id = $produto");
    } else {
        mysqli_query($conn, "UPDATE produtos SET quantidade = quantidade - $quant WHERE id = $produto");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Movimentações</title>
</head>
<body>

<h2>Movimentações de Estoque</h2>

<form method="POST">
    <select name="produto">
        <?php while ($p = mysqli_fetch_assoc($produtos)): ?>
            <option value="<?= $p['id'] ?>"><?= $p['nome'] ?></option>
        <?php endwhile; ?>
    </select><br>

    <select name="tipo">
        <option value="entrada">Entrada</option>
        <option value="saida">Saída</option>
    </select><br>

    <input type="number" name="quantidade" placeholder="Quantidade" required><br>

    <button type="submit">Registrar</button>
</form>

</body>
</html>
