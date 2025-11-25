<?php

require_once "../required.php";

verificar_logado();

$portfolio = get_portfolio();

$id = !empty($_GET["id"]) ? intval($_GET["id"]) : 0;
$ce = select_sql_unico("SELECT * FROM portfolio WHERE id=$id");

$form = !empty($_GET["imagens"]) && !empty($_GET["nome"]);
if($form){
  $imagens = $_GET["imagens"];
  $nome = $_GET["nome"];

  idu_sql("UPDATE portfolio SET imagens='$imagens',nome='$nome' WHERE id=$id");
  header("Location: portfolio.php");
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
        <a href="portfolio.php">PORTFÓLIO</a>
        <a href="logout.php">LOGOUT</a>
      </div>
    </div>
  </header>

  <main class="container my-5 text-center">

    <div class="row text-center">
      <div class="col-12">
        <h1>Portfólio Editar</h1>
      </div>
    </div>

    <div class="row mt-5">
      <div class="col-12">


        <form action="">

          <input type="hidden" name="id" value="<?= $id ?>">

          <input type="text" value="<?= $ce["imagens"] ?>" name="imagens" placeholder="imagens" required readonly id="imagens">
          <button type="button" class="btn btn-danger" onclick="abrir_popup('imagens')">Ficheiros</button>

          <br><br>

          <input type="text" value="<?= $ce["nome"] ?>" name="nome" placeholder="Título" required>

          <br><br>

          <input type="submit" value="Editar">

        </form>
        

      </div>
    </div>

  </main>

</body>
</html>