<?php
$form = !empty($_GET["id"]);
if($form){
  $id = intval($_GET["id"]);
  $pe = get_predio_especifico($id);
  $pai = get_projeto_especifico($pe["id_projeto"]);
  $imagens = json_decode($pe["imagens"]);
}
?>

<!--------------------------------------------------------------------- Main --------------------------------------------------------------------->
  <!-----------------------------------------Desktop ---------------------------------------->
  <main class="container-fluid">
    <div class="row projeto_especifico_row_alt">
      <div class="col-1"></div>
      <div class="col-lg-1 col-2">
        <h1 class="projeto_especifico_fs"><?= $pe["tipo"] ?></h1>
        <hr class="projeto_especifico_hr">
      </div>
    
      <div class="col-lg-5 col-8 text-dark projeto_especifico_margem">
          <h2>Projetos em Comercialização</h2> 
          <h2><?= $pai["nome"] ?></h2>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-10 m-auto">
        <div id="projeto_especifico" class="carousel slide position-relative">

          <div class="carousel-indicators projeto_especifico_indicators position-absolute start-50 translate-middle-x bottom-0">
            <?php foreach ($imagens as $i => $link): ?>

              <button type="button" data-bs-target="#projeto_especifico" data-bs-slide-to="<?= $i ?>" class="<?= ($i == 0) ? "active" : "" ?>" <?= ($i == 0) ? 'aria-current="true"' : '' ?> aria-label="Slide <?= $i + 1 ?>"></button>

            <?php endforeach ?>
          </div>

          <div class="carousel-inner">

            <?php foreach ($imagens as $i => $link): ?>

                <div class="carousel-item <?= ($i == 0) ? "active" : "" ?>">
                  <img src="<?= $link ?>" class="d-block w-100" alt="<?= $i ?>">
                </div>          
    
            <?php endforeach ?>

          </div>
          
          <div>

            <button class="carousel-control-prev" type="button" data-bs-target="#projeto_especifico" data-bs-slide="prev">
              <img src="public/imagens/setas/seta-tipo-de-fogo-esquerda-cinza.svg" class="projeto_especifico_control_left" alt="Previous">
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#projeto_especifico" data-bs-slide="next">
              <img src="public/imagens/setas/seta-tipo-de-fogo-direita-cinza.svg" class="projeto_especifico_control_right " alt="Next">
            </button>
          </div>
        </div>

      </div>
    </div>
    
    <div class="row">
      <div class="col-12 projeto_margem_icons">

      </div>
    </div>

    <div class="row">
      <div class="col-12 d-block d-sm-flex align-items-center justify-content-center gap-md-5 mt-5">

        <a href="projeto.php?id=<?= $pai["id"]  ?>" class="galeria_p m-auto me-sm-5"></a>
        <a href="contactos.php" class="visita_c m-auto mx-sm-5"></a>
        <a href="https://www.facebook.com/" class="partilhar_face m-auto ms-sm-5"></a>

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