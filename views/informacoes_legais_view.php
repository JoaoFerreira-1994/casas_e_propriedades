<?php

$form = !empty($_GET["id"]);
if($form){
  $id = intval($_GET["id"]);
  $info = select_sql_unico("SELECT * FROM informacoes WHERE id = $id");
}

?>

<!--------------------------------------------------------------------- Main --------------------------------------------------------------------->
  <!-----------------------------------------Desktop ---------------------------------------->
  <main class="container-fluid margem_main">
    <div class="row">
      <div class="col-11 div_historial">
        <h1 class="mx-5 mt-5"><?= $info["nome"] ?></h1>
        <hr class="mx-5 mt-1">
      </div>
    </div>


    <div class="row">
      <div class="col-11 text-dark m-auto px-0">
        <p> <?= $info["copy"] ?> </p>
      </div>
    </div>

  </main>