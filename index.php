<?php include("db.php"); ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Lista de Filmes</title>
</head>
<body>
  <h1>🎥 Meus Filmes</h1>

  <a href="cadastrar.php">Adicionar novo filme</a><br><br>

  <table cellpadding="10">
    <tr>
      <th>ID</th>
      <th>Título</th>
      <th>Gênero</th>
      <th>Ano</th>
      <th>Ações</th>
    </tr>

    <?php
    $sql = "SELECT * FROM filmes";
    $resultado = mysqli_query($conn, $sql);

    while ($filme = mysqli_fetch_assoc($resultado)) {
        echo "<tr>";
        echo "<td>".$filme['id']."</td>";
        echo "<td>".$filme['titulo']."</td>";
        echo "<td>".$filme['genero']."</td>";
        echo "<td>".$filme['ano']."</td>";
        echo "<td>
                <a href='editar.php?id=".$filme['id']."'>Editar</a> | 
                <a href='excluir.php?id=".$filme['id']."'>Excluir</a>
              </td>";
        echo "</tr>";
    }
    ?>
  </table>
</body>
</html>
