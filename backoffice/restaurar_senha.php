<?php

require_once "../required.php";

$form = !empty($_POST["login"]) && !empty($_POST["codigo_recuperacao"]) && !empty($_POST["senha"]);
if($form){
  $login = $_POST["login"];
  $codigo_recuperacao = $_POST["codigo_recuperacao"];
  $senha = $_POST["senha"];
  if(restaura_senha($login, $codigo_recuperacao, $senha)){
    header("Location: index.php");
  }
}

?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Restaurar_senha</title>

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
    <div class="row my-5">
      <div class="col-12 text-center my-3">

        <form action="" class="caixa" method="post" autocomplete="off">
          <h3>Restaurar Senha</h3>

          <?php if($form): ?>
            <br>
            <h3 class="text-danger">Código ou Login inválido!</h3>
          <?php endif ?>

          <br>
          <input type="text" name="login" placeholder="Login" autofocus required>
          <br><br>
          <input type="number" name="codigo_recuperacao" placeholder="Código de Recuperação" required>
          <br><br>
          <input type="password" name="senha" placeholder="Nova Senha" required>
          <br><br>
          <input type="submit" value="Enviar Código">
        </form>

      </div>
    </div>
  </main>
  
</body>
</html>