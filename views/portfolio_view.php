<?php
$form = !empty($_GET["id"]);
if($form){
  $id = intval($_GET["id"]);
  $pe = get_portfolio_especifico($id);
  $imagens = json_decode($pe["imagens"]);
}

?>


<!--------------------------------------------------------------------- Main --------------------------------------------------------------------->
  <!-----------------------------------------Desktop ---------------------------------------->
  <main class="container-fluid">
    <div class="row">
      <div class="col-12 margem_mobile_portfolio">
        <h1>Portfólio</h1>
        <h1 class="mt-2"><?= $pe["nome"]?></h1>
        <hr>
      </div>
    </div>

    <div class="row d-flex justify-content-center mb-5">
      <div class="col-1"></div>
      <div class="col-lg-6 col-12">
        <div id="carousel_portfolio<?= $id ?>" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="">
              <img id="imagem_port_principal" src="<?= $imagens[0] ?>" alt="preview" class="mx-auto d-block">
            </div>
          </div>
        </div>
      </div>

      <div class="col-4 px-0 mb-5">
        <div class="grid_portfolio">
          <div id="carousel_portfolio_<?= $id  ?>" class="carousel slide" data-bs-ride="carousel">

            <button class="carousel-control-prev" type="button" data-bs-target="#carousel_portfolio_<?= $id ?>" data-bs-slide="prev">
              <img src="public/imagens/setas/seta-portfolio-esquerda.svg" class="portfolio_control_left" alt="Previous" aria-hidden="true">
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carousel_portfolio_<?= $id ?>" data-bs-slide="next">
              <img src="public/imagens/setas/seta-portfolio-direita.svg" class="portfolio_control_right" alt="Next" aria-hidden="true">
            </button>
            

            <div class="carousel-inner">

              <?php

                $total_paginas_portfolio = ceil(count($imagens)/8);

              ?>

              <?php for ($j = 0 ; $j < $total_paginas_portfolio; $j++): ?>

                <div class="carousel-item portfolio_padd <?= ($j == 0 ) ? "active" : "" ?> ">
                  <div class="grid">

                    <?php $ip = get_imagens_pagina_portfolio($p["id"], $j+1) ?>

                    <?php foreach ($ip as $i => $foto): ?>

                      <img src="<?= $foto ?>" class="d-block px-0 src_js" alt="<?= $foto ?>" onclick="document.getElementById('imagem_port_principal').src='<?= $foto ?>'">

                    <?php endforeach ?>

                  </div>
                </div>

              <?php endfor ?>
            </div> 
          </div> 
        </div>  
      </div> 
      

  <!----------------------------------------- Mobile ---------------------------------------->

  <!----------------------------------------- /Mobile ---------------------------------------->
  </main>