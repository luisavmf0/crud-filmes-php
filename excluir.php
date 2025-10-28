<?php
include("db.php");

$id = $_GET["id"];

$sql = "DELETE FROM filmes WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    echo "<p>Filme excluído com sucesso!</p>";
    echo "<a href='index.php'>Voltar à lista</a>";
} else {
    echo "Erro: " . mysqli_error($conn);
}
?>
