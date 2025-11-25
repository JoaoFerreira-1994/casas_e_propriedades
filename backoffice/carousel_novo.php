<?php

require_once "../required.php";

verificar_logado();

$carousel = get_carousel();

$form = !empty($_GET["imagem"]) && !empty($_GET["titulo"]) && !empty($_GET["texto"]);
if($form){
  $imagem = $_GET["imagem"];
  $titulo = $_GET["titulo"];
  $texto = $_GET["texto"];

  idu_sql("INSERT INTO carousel (imagem, titulo, texto) VALUES ('$imagem', '$titulo', '$texto')");
  header("Location: carousel.php");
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

  <!-- LOCAL JS -->
  <script src="../public/js/funcoes.js"></script>

</head>
<body>
  <header class="container-fluid bg-dark">
    <div class="row">
      <div class="col-8 px-0 py-4 text-dark backoffice_menu">
        <a href="carousel.php">CARROSEL</a>
        <a href="logout.php">LOGOUT</a>
      </div>

    </div>
  </header>


  <main class="container my-5 text-center">

    <div class="row text-center">
      <div class="col-12">
        <h1>Carousel Novo</h1>
      </div>
    </div>

    <div class="row mt-5">
      <div class="col-12">


        <form action="">

          <input type="text" name="imagem" placeholder="Imagem" required readonly id="imagem">
          <button type="button" class="btn btn-danger" onclick="abrir_popup('imagem')">Ficheiros</button>

          <br><br>

          <input type="text" name="titulo" placeholder="Título" required>

          <br><br>

          <input type="text" name="texto" placeholder="Texto" required>

          <br><br>

          <input type="submit" value="Registar">

        </form>
        

      </div>
    </div>

  </main>

</body>
</html>