<?php

$preencher="";
$sucesso="";

$form = !empty($_POST["nome"]) && !empty($_POST["telefone"]) && !empty($_POST["email"]) && !empty($_POST["mensagem"]);
if($form){

  $g_recaptcha_response = $_POST["g-recaptcha-response"];
  $chave_secreta = "6LeFd8wrAAAAAOrR4Z8otjCIow-oDkOdaLcv5NGP";
  $resposta = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$chave_secreta&response=$g_recaptcha_response");
  $google = json_decode($resposta);

  if($google->success){

    $nome = $_POST["nome"];
    $telefone = $_POST["telefone"];
    $email = $_POST["email"];
    $mensagem = $_POST["mensagem"];

    $mensagem_final = "
      - Nome: $nome
      - Telefone: $telefone
      - E-mail: $email
      - Mensagem: $mensagem
    ";

    if(!empty($_POST["receber_copia"])){
      mail($contactos["email_formulario"].",".$email, "Contactos do Site Casas", $mensagem_final);
    }
    else{
      mail($contactos["email_formulario"], "Contactos do Site Casas", $mensagem_final);
    }

    $sucesso="SUCESSO!";

  }

  else{$preencher="Preencha o recaptcha";}
  
}

?>

<!--------------------------------------------------------------------- Main --------------------------------------------------------------------->
  <!-----------------------------------------Desktop ---------------------------------------->
  <main class="container-fluid margem_main">
    <div class="row">
      <div class="col-1"></div>
      <div class="col-md-2 col-12 mx-4">
        <h1>Contactos</h1>
        <hr>
      </div>
      <div class="col-md-5 text-center text-md-start col-12 text-dark contactos_margin px-5">
        <h3>Morada</h3>
        <p><?= $contactos["morada"] ?></p>
        <h3>E-mail</h3>
        <p><?= $contactos["email"] ?></p>
      </div>
      <div class="col-md-3 col-12 text-center text-md-start text-dark contactos_margin_telef">
        <h3>Telefone</h3>
        <p><?= $contactos["telefone"] ?></p>
      </div>
    </div>

    <div class="row">
      <div class="col-5 px-0 contactos_marque">
        <h1 class="contactos_h1">Marques a sua visita</h1>
        <hr class="contactos_hr">
      </div>
    </div>

    <?php if($form): ?>
      <div class="row">
        <div class="col-12 py-1">
          <p class="text-danger text-center"><?php echo $preencher; ?> <?php echo $sucesso; ?></p>
        </div>
      </div>
    <?php endif ?>

    <div class="row d-flex justify-content-center px-5">
      <div class="col-12 text-dark">

        <form action="" id="formulario_contactos" method="post">

          <input type="text" placeholder="*Nome" name="nome" class="contactos_bg w-100 border-0 p-2" required></input>

          <input type="number" placeholder="*Telemóvel" name="telefone" class="contactos_bg w-100 border-0 my-3 p-2" required></input>

          <input type="text" placeholder="*E-mail" name="email" class="contactos_bg w-100 border-0 p-2" required></input>

          <textarea  name="mensagem" placeholder="*Mensagem" class="contactos_bg contactos_textarea w-100 border-0 my-3 px-2" required maxlength="250"></textarea>

          <div class="d-flex justify-content-between flex-column flex-md-row">
            <div>
              <div>*Campos de Preenchimento Obrigatório</div>
              <div class="d-flex align-items-center gap-2 mt-2 mb-2">
                <input type="checkbox" name="receber_copia">
                <div>Desejo receber uma cópia desta mensagem no seu e-mail</div>
              </div>
            </div>

            <div class="me-3 mb-2">
              <div class="g-recaptcha" data-sitekey="6LeFd8wrAAAAAIM8lG13tQBU3ZaDXwqqcjj5quZv"></div>
            </div>
          </div>  

          <div class="text-center mt-3 mb-3">
            <input type="submit" value="Enviar" class="contactos_enviar text-light border-0 px-4 py-1">
          </div>

        </form>

      </div>
    </div>

  <!----------------------------------------- Mobile ---------------------------------------->

  <!----------------------------------------- /Mobile ---------------------------------------->
  </main>