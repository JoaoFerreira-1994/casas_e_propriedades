<?php

require_once "../required.php";

verificar_logado();

$carousel = get_carousel();

$form = !empty($_GET["nome"]) && !empty($_GET["acabamentos"]);
if($form){
  $nome = $_GET["nome"];
  $acabamentos = $_GET["acabamentos"];

  idu_sql("INSERT INTO projetos (nome, acabamentos) VALUES ('$nome', '$acabamentos')");
  header("Location: projetos.php");
}

?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Backoffice</title>

  <!-- BOOTSTRAP -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>

  <!-- LOCAL CSS -->
  <link rel="stylesheet" href="css/style.css">

  <!-- TINYMCE -->
  <script src="../public/js/tinymce/tinymce.min.js"></script>
  <script src="../public/js/difere.js"></script>

  <!-- LOCAL JS -->
  <script src="../public/js/funcoes.js"></script>

</head>
<body>

  <header class="container-fluid bg-dark">
    <div class="row">
      <div class="col-8 px-0 py-4 text-dark backoffice_menu">
        <a href="projetos.php">PROJETOS</a>
        <a href="logout.php">LOGOUT</a>
      </div>

    </div>
  </header>

  <main class="container my-5 text-center">

    <div class="row text-center">
      <div class="col-12">
        <h1>Projetos Novo</h1>
      </div>
    </div>

    <div class="row mt-5">
      <div class="col-12">


        <form action="">

          <input type="text" name="nome" placeholder="Nome" required>

          <br><br>

          <textarea name="acabamentos"></textarea>

          <br><br>

          <input type="submit" value="Registar">

        </form>
        

      </div>
    </div>

  </main>

</body>
</html>