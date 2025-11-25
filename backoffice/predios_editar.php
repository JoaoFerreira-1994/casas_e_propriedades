<?php

require_once "../required.php";

verificar_logado();

$id = !empty($_GET["id"]) ? intval($_GET["id"]) : 0;
$ce = get_predio_especifico($id);

$form = !empty($_GET["nome"]) && isset($_GET["mostrar_na_home"]) && !empty($_GET["tipo"]) && !empty($_GET["id_projeto"]) && !empty($_GET["imagens"]);
if($form){
  $nome = $_GET["nome"];
  $mostrar_na_home = $_GET["mostrar_na_home"];
  $tipo = $_GET["tipo"];
  $id_projeto = $_GET["id_projeto"];
  $imagens = $_GET["imagens"];

  idu_sql("UPDATE predios SET nome='$nome',mostrar_na_home='$mostrar_na_home', tipo='$tipo', id_projeto=$id_projeto,imagens='$imagens'  WHERE id=$id");
  header("Location: predios.php");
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
        <a href="predios.php">TIPO DE FOGO</a>
        <a href="logout.php">LOGOUT</a>
      </div>

    </div>
  </header>


  <main class="container my-5 text-center">

    <div class="row mt-5">
      <div class="col-12">


        <form action="">

        <input type="hidden" name="id" value="<?= $id ?>">

          <input type="text" name="nome" placeholder="Nome" value="<?= $ce["nome"] ?>" required>

          <br><br>

          <select name="mostrar_na_home" required>
            <option value="">--- Mostrar na Home ---</option>
            <option value="0" <?= ($ce["mostrar_na_home"] == 0) ? "selected" : "" ?>>Não</option>
            <option value="1" <?= ($ce["mostrar_na_home"] == 1) ? "selected" : "" ?>>Sim</option>
          </select>

          <br><br>

          <input type="text" name="tipo" placeholder="Tipo" maxlength="5" value="<?= $ce["tipo"] ?>" required>

          <br><br>

          <select name="id_projeto" required>
            <option value="">--- Projeto Pai ---</option>
            
            <?php $projetos = get_projetos_dropdown(); ?>
            <?php foreach($projetos as $pai): ?>

              <option value="<?= $pai["id"] ?>"  <?= ($ce["id_projeto"] == $pai["id"]) ? "selected" : "" ?>><?= $pai["nome"] ?></option>

            <?php endforeach ?>
            
          </select>

          <br><br>

          <input type="text" name="imagens" placeholder="Imagens" required readonly id="imagens" value='<?= $ce["imagens"] ?>'>
          <button type="button" class="btn btn-danger" onclick="abrir_popup('imagens')">Ficheiros</button>

          <br><br>


          <input type="submit" value="Registar">

        </form>
        

      </div>
    </div>

  </main>

</body>
</html>