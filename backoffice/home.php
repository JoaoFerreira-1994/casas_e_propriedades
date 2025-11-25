<?php
  require_once "../required.php";

  verificar_logado();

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

</head>
<body>

  <header class="container-fluid bg-dark">
    <div class="row">
      <div class="col-12 px-0 py-4 text-dark backoffice_menu">
        <a href="home.php">HOME</a>
        <a href="carousel.php">CABEÇALHO</a>
        <a href="contactos.php">CONTACTOS</a>
        <a href="empresa.php">EMPRESA</a>
        <a href="projetos.php">PROJETOS</a>
        <a href="predios.php">TIPOS DE FOGO</a>
        <a href="portfolio.php">PORTFÓLIO</a>
        <a href="nova_pass.php">NOVA PASSWORD</a>
        <a href="logout.php">LOGOUT</a>
      </div>

    </div>
  </header>

  <main class="container my-5">

    <div class="row text-center">
      <div class="col-12 mt-5">
        <h1>Bem-vindo, <?= $_SESSION["usuario"]["nome"] ?></h1>
      </div>

  </main>

</body>
</html>