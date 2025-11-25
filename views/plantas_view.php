<?php

$form = !empty($_GET["id"]);
if($form){
  $id = intval($_GET["id"]);
  $pai = select_sql_unico("SELECT nome,plantas FROM projetos WHERE id = $id");
  $resultado = select_sql("SELECT * FROM predios WHERE id_projeto = $id");
}
?>


<!--------------------------------------------------------------------- Main --------------------------------------------------------------------->
  <!-----------------------------------------Desktop ---------------------------------------->
  <main class="container-fluid margem_main">
    <div class="row">
      <div class="col-11 div_historial">
        <h1 class="mx-5 mt-5">Plantas e Preçários - (<?= $pai["nome"] ?>)</h1>
        <hr class="mx-5 mt-1">
      </div>
    </div>

    <div class="row">
      <div class="col-11 text-dark m-auto px-0 mt-3">
        <p><?= $pai["plantas"] ?></p>
      </div>
    </div>

    <div class="row mt-5">
      <div class="col-12 mb-5">
        <table class="text-dark text-center m-auto border border-1 border-dark">
          <tr class="border border-1 border-dark">
            <th class="py-4 px-5 border border-1 border-dark">Tipologia</th>
            <th class="py-4 px-5 border border-1 border-dark">Área</th>
            <th class="py-4 px-5 border border-1 border-dark">Estado</th>
            <th class="py-4 px-5 border border-1 border-dark">Valor</th>
          </tr>

          <?php foreach ($resultado as $r): ?>

            <tr class="border border-1 border-dark">
              <td class="py-4 px-5 border border-1 border-dark"><?= $r["tipo"] ?></td>
              <td class="py-4 px-5 border border-1 border-dark"><?= $r["preco"] ?></td>
              <td class="py-4 px-5 border border-1 border-dark"><?= $r["estado"] ?></td>
              <td class="py-4 px-5 border border-1 border-dark"><?= $r["area"] ?></td>
            </tr>

          <?php endforeach ?>

        </table>
      </div>
    </div>

  <!----------------------------------------- Mobile ---------------------------------------->

  <!----------------------------------------- /Mobile ---------------------------------------->
  </main>