<?php

$predios = get_todos_predios_home();
$total_predios = count($predios);


?>
  
  <!--------------------------------------------------------------------- Main --------------------------------------------------------------------->

  <!-----------------------------------------Desktop ---------------------------------------->

  <main class="container-fluid margem_main">

    <?php foreach ($predios as $i => $p): ?>

      <?php
      
      $pai = get_projeto_especifico($p["id_projeto"]);
      $imagens = json_decode($p["imagens"]);
      
      ?>

      <div class="row d-none d-lg-block">
        <div class="col-12">
          <h1><?= $pai["nome"] ?></h1>
          <hr>
        </div>
      </div>

      <div class="row altura_carrosel d-none d-lg-block">
        <div class="col-12 px-0">
          <div id="card_destaques_<?=$p["id"]?>" class="carousel slide" data-bs-ride="carousel">

            <div class="card_propriedades">

              <h3><?= $pai["nome"] ?></h3>

              <hr>
              
              <h3 class="text-uppercase my-3"><?= $p["tipo"] ?></h3>

              <div class="carousel-indicators">

                <?php

                $total_paginas = ceil(count($imagens)/4);

                ?>

                <?php for ($j = 0 ; $j<$total_paginas; $j++): ?>

                  <button type="button" data-bs-target="#card_destaques_<?=$p["id"]?>" data-bs-slide-to="<?= $j ?>" class="<?= ($j == 0 ) ? "active" : "" ?>" aria-current="true" aria-label="Slide <?= $j+1 ?>"></button>

                <?php endfor ?>

              </div>

              <button class="carousel-control-prev" type="button" data-bs-target="#card_destaques_<?=$p["id"]?>" data-bs-slide="prev">
                <img src="public/imagens/setas/seta-esquerda-branca.svg" class="indicadores" alt="Previous">
              </button>

              <button class="carousel-control-next" type="button" data-bs-target="#card_destaques_<?=$p["id"]?>" data-bs-slide="next">
                <img src="public/imagens/setas/seta-direita-branca.svg" class="indicadores" alt="Next">
              </button>
              
              <div class="d-flex justify-content-center">
                <a href="projetos.php?id=<?= $p["id"] ?>">
                  <button class="button_ver_mais text-uppercase">Ver Mais</button>
                </a>
              </div>
            </div>

            <div class="carousel-inner">

              <?php for ($j = 0 ; $j<$total_paginas; $j++): ?>

                <div class="carousel-item <?= ($j == 0 ) ? "active" : "" ?> carousel_padd">
                  <div class="grid">

                    <?php $ip = get_imagens_pagina($p["id"], $j+1) ?>

                    <?php foreach ($ip as $foto): ?>

                      <img src="<?= $foto ?>" class="d-block" alt="<?= $foto ?>">

                    <?php endforeach ?>

                  </div>
                </div>

              <?php endfor ?>

            </div>
          </div> 
        </div> 
      </div>   
      
      <?php if($i < count($predios)-1): ?>

        <div class="row d-none d-lg-block">
          <div class="col-12 shadow_divisoria">
          </div>
        </div>
      
      <?php endif ?>

    <?php endforeach ?>



  <!----------------------------------------- Mobile ---------------------------------------->
    <?php foreach ($predios as $i => $p): ?>
      <div class="row d-block d-lg-none">
        <div class="col-12">
          <h1 class="margin_top mx-1"><?= $pai["nome"] ?></h1>
          <hr class="mx-1">
        </div>
      </div>

      <div class="row d-block d-lg-none ">
        <div class="col-12 px-0">
          <div id="card_destaques_mobile_<?= $p["id"] ?>" class="carousel slide" data-bs-ride="carousel">

            <div class="card_propriedades">

              <h3><?= $pai["nome"] ?></h3>

              <hr class="mb-0">
              
              <h3 class="text-uppercase my-3"><?= $p["tipo"] ?></h3>

              <div class="carousel-indicators">

                <?php for ($j = 0 ; $j<$total_paginas; $j++): ?>

                  <button type="button" data-bs-target="#card_destaques_mobile_<?= $p["id"] ?>" data-bs-slide-to="<?= $j ?>" class="<?= ($j == 0 ) ? "active" : "" ?>" aria-current="true" aria-label="Slide <?= $j+1 ?>"></button>

                <?php endfor ?>

              </div>

              <button class="carousel-control-prev" type="button" data-bs-target="#card_destaques_mobile_<?= $p["id"] ?>" data-bs-slide="prev">
                <img src="public/imagens/setas/seta-esquerda-branca.svg" class="indicadores" alt="Previous">
              </button>

              <button class="carousel-control-next" type="button" data-bs-target="#card_destaques_mobile_<?= $p["id"] ?>" data-bs-slide="next">
                <img src="public/imagens/setas/seta-direita-branca.svg" class="indicadores" alt="Previous">
              </button>
              
              <div class="d-flex justify-content-center">
                <a href="projetos.php?id=<?= $p["id"] ?>">
                  <button class="button_ver_mais text-uppercase">Ver Mais</button>
                </a>
              </div>
            </div>

            <div class="carousel-inner">

            <?php for ($j = 0 ; $j<$total_paginas; $j++): ?>

              <div class="carousel-item <?= ($j == 0 ) ? "active" : "" ?>  carossel_padd">
                <div>
                  <img src="<?= $imagens[$j] ?>" class="d-block w-100 px-5" alt="<?= $imagens[$j] ?>">
                </div>
              </div>

            <?php endfor ?>

            </div>
          </div> 
        </div> 
      </div>

      

      <?php if($i < count($predios)-1): ?>
        <div class="row d-block d-lg-none">
          <div class="col-12 shadow_divisoria"></div>
        </div>
      <?php endif ?>
      
    <?php endforeach ?>
    
    <div class="mobile_space"></div>
  <!----------------------------------------- /Mobile ---------------------------------------->
  </main>