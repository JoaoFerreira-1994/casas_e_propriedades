<?php

$form = !empty($_GET["id"]);
if($form){
  $id = intval($_GET["id"]);
  $pe = get_projeto_especifico($id);
  $predios = get_todos_predios_pai($id);
}

?>

<!--------------------------------------------------------------------- Main --------------------------------------------------------------------->
  <!-----------------------------------------Desktop ---------------------------------------->
  <main class="container-fluid">
    <div class="row">
      <div class="col-12">
        <h1>Projetos em Comercialização</h1>
        <h1 class="mt-2"><?= $pe["nome"] ?></h1>
        <hr>
      </div>
    </div>

    <div class="row mt-5">

    <div class="col-11 px-2 m-auto d-flex justify-content-center gap-4 flex-wrap">

      <?php foreach($predios as $p): ?>

        <?php 
          $imagens = json_decode($p["imagens"]); 
        ?>

        <div class="back_img_projetos" style="background-image: url('<?= $imagens[0] ?>')">

          <div class="d-flex justify-content-center">
            <div class="card_projetos">
              <h3><?= $p["nome"] ?> - <?= $p["tipo"] ?></h3>
              <hr class="m-0">
            </div> 
          </div>

          <div class="d-flex justify-content-end">
            <a href="projeto_especifico.php?id=<?= $p["id"]?>">
              <button class="text-light border-0 projetos_botao fw-bold px-4 py-2">VER MAIS</button>
            </a>
          </div>
        </div>

      <?php endforeach ?>
  
      </div>
    </div>
    
    <div class="row background_acabamentos mt-5">
      <div class="col-12 m-auto text-center">
        <h1 class="mt-4 mx-0">Acabamentos, Plantas e Preçários</h1>
        <hr class="m-auto">
        <div class="col-12 d-flex align-items-center justify-content-center gap-4 mb-5 mt-4">
          <a href="acabamentos.php?id=<?= $id ?>" class="acabamentos_p"></a>
          <a href="plantas.php?id=<?= $id ?>" class="plantas_p"></a>
        </div>
      </div>
    </div>
  <!----------------------------------------- Mobile ---------------------------------------->

  <!----------------------------------------- /Mobile ---------------------------------------->
  </main>