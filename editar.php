<?php include("db.php"); ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Editar Filme</title>
</head>
<body>
  <h1>Editar Filme</h1>

  <?php
  $id = $_GET["id"];
  $sql = "SELECT * FROM filmes WHERE id = $id";
  $resultado = mysqli_query($conn, $sql);
  $filme = mysqli_fetch_assoc($resultado);
  ?>

  <form action="" method="POST">
    Título: <input type="text" name="titulo" value="<?php echo $filme['titulo']; ?>" required><br><br>
    Gênero: <input type="text" name="genero" value="<?php echo $filme['genero']; ?>" required><br><br>
    Ano: <input type="number" name="ano" value="<?php echo $filme['ano']; ?>" required><br><br>
    <input type="submit" value="Salvar alterações">
  </form>

  <?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $titulo = $_POST["titulo"];
      $genero = $_POST["genero"];
      $ano = $_POST["ano"];

      $sql = "UPDATE filmes SET titulo='$titulo', genero='$genero', ano='$ano' WHERE id=$id";
      if (mysqli_query($conn, $sql)) {
          echo "<p>Filme atualizado com sucesso!</p>";
          echo "<a href='index.php'>Voltar à lista</a>";
      } else {
          echo "Erro: " . mysqli_error($conn);
      }
  }
  ?>
</body>
</html>
