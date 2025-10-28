<?php include("db.php"); ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastrar Filme</title>
</head>
<body>
  <h1>Adicionar Filme</h1>

  <form action="" method="POST">
    Título: <input type="text" name="titulo" required><br><br>
    Gênero: <input type="text" name="genero" required><br><br>
    Ano: <input type="number" name="ano" required><br><br>
    <input type="submit" value="Salvar">
  </form>

  <?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $titulo = $_POST["titulo"];
      $genero = $_POST["genero"];
      $ano = $_POST["ano"];

      $sql = "INSERT INTO filmes (titulo, genero, ano) VALUES ('$titulo', '$genero', '$ano')";
      if (mysqli_query($conn, $sql)) {
          echo "<p>Filme adicionado com sucesso!</p>";
          echo "<a href='index.php'>Voltar à lista</a>";
      } else {
          echo "Erro: " . mysqli_error($conn);
      }
  }
  ?>
</body>
</html>
