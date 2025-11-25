<?php

require_once "../required.php";

$form = !empty($_POST["login"]) && !empty($_POST["senha"]);
if($form){
  $login = $_POST["login"];
  $senha = $_POST["senha"];
  if(fazer_login($login, $senha)){
    header("Location: home.php");
  }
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
<body>

  <header class="container-fluid bg-dark">
    <div class="row">
      <div class="col-12 px-0 py-4 text-dark backoffice_menu">
        <a href="index.php">Login</a>
        <a href="nova_pass.php">Nova Password</a>
      </div>

    </div>
  </header>

  <main class="container">

    <div class="row">
      <div class="col-10 mt-5">
        <h2>Fazer Login <span class="fs-5">É necessário fazer login para ter acesso ao sistema</span></h2>
        <hr class="w-75">
      </div>
    </div>
    </div>

    <div class="row">

      <div class="col-12 rounded text-left">

        <h5>Login:*</h5>

        <form action="" method="post">

          <?php if($form): ?>

            <h5 class="text-danger">Login Inválido!</h5>

          <?php endif ?>

          <input type="text" name="login" placeholder="Login" required autofocus>
          <br><br>
          <h5>Password:*</h5>
          <input type="password" name="senha" placeholder="Palavra-passe" required>
          <br><br>
          <a href="recuperar.php">Recuperar Senha</a>
          <br><br>
          <input type="submit" value="Entrar" class="btn btn-success">
          <br><br>
        </form>

      </div> 
    </div>

    <div class="row">
      <div class="col-12 d-flex justify-content-center mt-5">
        <h5><span class="text-decoration-underline">@ 2025 Grupo MediaMaster</span> - Todos os direitos reservados</h5>
      </div>
    </div>  

  </main>

</body>
</html>