<?php

require_once "../required.php";

verificar_logado();

$invalido = "";

$form = !empty($_POST["login"]);
if($form){
  $login = $_POST["login"];
  $pesquisar = select_sql_unico("SELECT * FROM _backoffice WHERE login='$login'");

  if($pesquisar){
    recuperar_senha($login);
    header("Location: restaurar_senha.php");
  }

  else ($invalido = "Login Inválido");
}

?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recuperar_senha</title>

  <!-- BOOTSTRAP -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>

  <!-- LOCAL CSS -->
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <header class="container-fluid">

  </header>

  <main class="container my-5">
    <div class="row">
      <div class="col-12 text-center">

        <form action="" class="caixa" method="post" autocomplete="off">
          <h3>Alterar Password</h3>

          <?php if($form): ?>
            <?php if($invalido): ?>

              <br>
              <p class="text-danger"><?= $invalido ?></p>

            <?php endif ?>
          <?php endif ?>


          <br>
          <input type="text" name="login" placeholder="Login" autofocus required>
          <br><br>
          <input type="submit" value="Enviar Código">
        </form>

      </div>
    </div>
   </main>
  
</body>
</html>