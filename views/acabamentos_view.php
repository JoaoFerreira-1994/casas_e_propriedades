<?php

$form = !empty($_GET["id"]);
if($form){
  $id = intval($_GET["id"]);
  $pai = select_sql_unico("SELECT nome,acabamentos FROM projetos WHERE id = $id");
  $resultado = select_sql("SELECT * FROM predios WHERE id_projeto = $id");
}
?>

<!--------------------------------------------------------------------- Main --------------------------------------------------------------------->
  <!-----------------------------------------Desktop ---------------------------------------->
  <main class="container-fluid margem_main">
    <div class="row">
      <div class="col-11 div_historial">
        <h1 class="mx-5 mt-5">Acabamentos - (<?= $pai["nome"] ?>)</h1>
        <hr class="mx-5 mt-1">
      </div>
    </div>

    <div class="row">
      <div class="col-11 text-dark m-auto px-0">
        <p><?= $pai["acabamentos"] ?></p>
      </div>
    </div>

  <!----------------------------------------- Mobile ---------------------------------------->

  <!----------------------------------------- /Mobile ---------------------------------------->
  </main>