<?php

require_once "../required.php";

verificar_logado();

$predios = get_todos_predios();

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
      <div class="col-12">
        <h1>Prédios</h1>
      </div>
    </div>

    <div class="row text-center mt-4">
      <div class="col-12">
        <a href="predios_novo.php" class="btn btn-danger">Novo</a>
      </div>
    </div>

    <div class="row mt-5">
      <div class="col-12">



        <table>
          <tr>
            <th>ID</th>
            <th>MOSTRAR NA HOME</th>
            <th>NOME</th>
            <th>TIPO</th>
            <th>PROJETO PAI</th>
            <th>1º IMAGEM</th>
            <th>AÇÕES</th>
          </tr>

          <?php foreach($predios as $i => $c): ?>

            <?php $imagens = json_decode($c["imagens"]) ?>
            <?php $pai = get_projeto_especifico($c["id_projeto"]) ?>

            <tr>
              <td><?= $c["id"] ?></td>
              <td><?= ($c["mostrar_na_home"]) ?  "Sim" : "Não" ?></td>
              <td><?= $c["nome"] ?></td>
              <td><?= $c["tipo"] ?></td>
              <td><?= $pai["nome"] ?></td>
              <td><img src="<?= $imagens[0] ?>" alt="" width="200"></td>
              <td>
                <div class="d-flex gap-3 w-100 h-100 justify-content-center">
                  <a href="predios_editar.php?id=<?= $c["id"] ?>" class="btn btn-outline-success">Editar</a>
                  <a href="predios_apagar.php?id=<?= $c["id"] ?>" class="btn btn-outline-danger">X</a>
                </div>
              </td>
            </tr>

          <?php endforeach ?>

        </table>

      </div>
    </div>

  </main>

</body>
</html>