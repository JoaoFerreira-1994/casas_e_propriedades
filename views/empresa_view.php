<?php

$form = !empty($_GET["id"]);
if($form){
  $id = intval($_GET["id"]);
  $ec = get_empresa_caracteristica($id);

}

?>

<!--------------------------------------------------------------------- Main --------------------------------------------------------------------->
  <!-----------------------------------------Desktop ---------------------------------------->
  <main class="container-fluid margem_main">
    <div class="row">
      <div class="col-11 div_historial">
        <h1 class="mx-4 mt-5"><?= $ec["nome"] ?></h1>
        <hr class="mx-4 mt-1">
      </div>
    </div>


    <div class="row">
      <div class="col-11 text-dark m-auto px-0">

        <p> <?= $ec["texto"] ?> </p>

      </div>
    </div>



  <!----------------------------------------- Mobile ---------------------------------------->

  <!----------------------------------------- /Mobile ---------------------------------------->
  </main>