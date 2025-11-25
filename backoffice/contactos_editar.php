<?php

require_once "../required.php";

verificar_logado();

$carousel = get_carousel();

$id = !empty($_GET["id"]) ? intval($_GET["id"]) : 0;
$ce = select_sql_unico("SELECT * FROM contactos");

$form = !empty($_GET["morada"]) && !empty($_GET["telefone"]) && !empty($_GET["email"]) && !empty($_GET["facebook"]) && !empty($_GET["email_formulario"]);
if($form){
  $morada = $_GET["morada"];
  $telefone = $_GET["telefone"];
  $email = $_GET["email"];
  $facebook = $_GET["facebook"];
  $email_formulario = $_GET["email_formulario"];

  idu_sql("UPDATE contactos SET morada='$morada',telefone='$telefone',email='$email',facebook='$facebook',email_formulario='$email_formulario' WHERE id=$id");
  header("Location: contactos.php");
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
        <a href="contactos.php">CONTACTOS</a>
        <a href="logout.php">LOGOUT</a>
      </div>

    </div>
  </header>

  <main class="container my-5 text-center">

    <div class="row text-center">
      <div class="col-12">
        <h1>Contactos</h1>
      </div>
    </div>

    <div class="row mt-5">
      <div class="col-12">


        <form action="">

          <input type="hidden" name="id" value="<?= $id ?>">

          <input type="text" value="<?= $ce["morada"] ?>" name="morada" placeholder="Morada" required>

          <br><br>

          <input type="text" value="<?= $ce["telefone"] ?>" name="telefone" placeholder="Telefone" required>

          <br><br>

          <input type="email" value="<?= $ce["email"] ?>" name="email" placeholder="E-mail" required>

          <br><br>

          <input type="url" value="<?= $ce["facebook"] ?>" name="facebook" placeholder="Link Facebook" required>

          <br><br>

          <input type="email" value="<?= $ce["email_formulario"] ?>" name="email_formulario" placeholder="E-mail Formulário" required>

          <br><br>

          <input type="submit" value="Editar">

        </form>
        

      </div>
    </div>

  </main>

</body>
</html>