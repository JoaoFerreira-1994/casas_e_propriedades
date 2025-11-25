<?php

require_once "../required.php";

verificar_logado();

$id = !empty($_GET["id"]) ? intval($_GET["id"]) : 0;

if($id === 0){
  header("location: portfolio.php");
  exit;
}

if(!empty($_POST["confirmacao"])){
  idu_sql("DELETE FROM portfolio WHERE id=$id");
  header("Location: portfolio.php");
  exit;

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

</head>

  <main class="container">
    <div class="col-12 text-center mt-5">
      <h1>APAGAR</h1>
      <h3 class="mt-5">Tem a certeza que quer apagar a informação com o ID = "<?= $id ?>"</h3>
    </div>

    <form action="" method="post" class="m-auto">
      <div class="text-center mt-5">
        <button type="submit" name="confirmacao" value="1" class="bg-danger border border-2 border-dark rounded-2 text-light px-3 py-3">APAGAR</button>
        <a href="portfolio.php" class="mx-4 text-decoration-none border border-2 border-dark rounded-2 text-light px-3 py-3 bg-secondary">CANCELAR</a>
      </div>
    </form>

  </main>