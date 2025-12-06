<?php
include "conexao.php";

if (isset($_POST["nome"])) {
    $nome = $_POST["nome"];
    mysqli_query($conn, "INSERT INTO categorias (nome) VALUES ('$nome')");
}


if (isset($_GET["del"])) {
    $id = $_GET["del"];
    mysqli_query($conn, "DELETE FROM categorias WHERE id=$id");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Categorias</title>
</head>
<body>

<h2>Categorias</h2>

<form method="POST">
    <input name="nome" placeholder="Nome da categoria" required>
    <button type="submit">Adicionar</button>
</form>

<h3>Lista:</h3>

<?php
$resultado = mysqli_query($conn, "SELECT * FROM categorias");

while ($linha = mysqli_fetch_assoc($resultado)) {
    echo $linha['nome']." 
    <a href='categorias.php?del=".$linha['id']."'>Excluir</a><br>";
}
?>

</body>
</html>
