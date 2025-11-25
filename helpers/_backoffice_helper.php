<?php

session_start();

function fazer_login($login, $senha){
  global $pdo;

  $consulta = $pdo->prepare("SELECT * FROM _backoffice WHERE login=?");
  $consulta->execute([$login]);
  $usuario = $consulta->fetch(PDO::FETCH_ASSOC);

  if(empty($usuario)){
    $consulta = $pdo->prepare("SELECT * FROM _backoffice WHERE login=? AND senha=?");
    $consulta->execute([$login, $senha]);
    $usuario = $consulta->fetch(PDO::FETCH_ASSOC);

    if(!empty($usuario)){
      $_SESSION["usuario"] = $usuario;
      return true;
    }
    else{
      return false;
    }
  }

  if(!empty($usuario) && password_verify($senha, $usuario["senha"])){
    $_SESSION["usuario"] = $usuario;
    return true;
  }
  else{
    return false;
  }
}

function verificar_logado(){
  if(empty($_SESSION["usuario"])){
    header("Location: index.php");
  }
}

function logout(){
  session_destroy();
  header("Location: index.php");
}

function recuperar_senha($login){
  global $pdo;

  $consulta = $pdo->prepare("SELECT * FROM _backoffice WHERE login=?");
  $consulta->execute([$login]);
  $usuario = $consulta->fetch(PDO::FETCH_ASSOC);

  if(!empty($usuario)){
    $codigo_recuperacao = random_int(100000, 999999);
    $id = $usuario["id"];
    idu_sql("UPDATE _backoffice SET codigo_recuperacao=$codigo_recuperacao WHERE id=$id");
    mail($usuario["email"], "Recuperação de Senha", $codigo_recuperacao);
  }
}

function restaura_senha($login, $codigo_recuperacao, $senha){

  $colaborador = select_sql_unico("SELECT * FROM _backoffice WHERE login='$login'");

  if(!empty($colaborador) && $colaborador["codigo_recuperacao"] == $codigo_recuperacao){
    $id = $colaborador["id"];
    $senha_cript = password_hash($senha, PASSWORD_DEFAULT);
    idu_sql("UPDATE _backoffice SET senha='$senha_cript',codigo_recuperacao=NULL WHERE id=$id");
    return true;
  }
  else{return false;}

}
?>