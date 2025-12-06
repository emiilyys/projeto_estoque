<?php
include "conexao.php";

$categorias = mysqli_query($conn, "SELECT * FROM categorias");

if (isset($_POST["nome"])) {
    $nome = $_POST["nome"];
    $descricao = $_POST["descricao"];
    $quantidade = $_POST["quantidade"];
    $categoria = $_POST["categoria"];

    mysqli_query($conn, "INSERT INTO produtos (nome, descricao, quantidade, id_categoria)
    VALUES ('$nome', '$descricao', $quantidade, $categoria)");
}

if (isset($_GET["del"])) {
    $id = $_GET["del"];
    mysqli_query($conn, "DELETE FROM produtos WHERE id=$id");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Produtos</title>
</head>
<body>

<h2>Produtos</h2>

<form method="POST">
    <input name="nome" placeholder="Nome" required><br>
    <input name="descricao" placeholder="Descrição"><br>
    <input type="number" name="quantidade" placeholder="Quantidade" required><br>

    <select name="categoria">
        <?php while ($c = mysqli_fetch_assoc($categorias)): ?>
            <option value="<?= $c['id'] ?>"><?= $c['nome'] ?></option>
        <?php endwhile; ?>
    </select><br>

    <button type="submit">Cadastrar</button>
</form>

<h3>Lista de produtos:</h3>

<?php
$produtos = mysqli_query($conn, "SELECT produtos.*, categorias.nome AS categoria FROM produtos 
JOIN categorias ON produtos.id_categoria = categorias.id");

while ($p = mysqli_fetch_assoc($produtos)) {
    echo $p['nome']." (".$p['categoria'].") - qtd: ".$p['quantidade']."
    <a href='produtos.php?del=".$p['id']."'>Excluir</a><br>";
}
?>

</body>
</html>
