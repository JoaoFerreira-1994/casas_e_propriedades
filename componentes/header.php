<?php 

require_once "required.php"; 

$contactos = get_contactos();
$projetos_dropdown = get_projetos_dropdown();
$carousel = get_carousel();
$projetos = get_projetos();
$portfolio = get_portfolio();
$empresa = get_empresa();
$informacoes = get_informacoes_legais()

?>

<!DOCTYPE html>
<html lang="pt">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Casas e Propriedades</title>

  <!-- BOOTSTRAP -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
    crossorigin="anonymous"></script>

  <!-- LOCAL CSS -->
  <link rel="stylesheet" href="public/css/style.css">

  <!-- FONTES LOCAL -->
  <link rel="stylesheet" href="public/css/fontes/dinpro/dinpro.css">
  <link rel="stylesheet" href="public/css/fontes/montserrat/montserrat.css">
  <link rel="stylesheet" href="public/css/fontes/opensans/opensans.css">

  <!-- JS LOCAL -->
  <script src="public/js/funcoes.js"></script>
  <script>
    var menu_atual = "<?= $menu_atual ?>";
  </script>
  

  <!-- reCAPTCHA -->
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>

  

</head>

<body>
  <!--------------------------------------------------------------------- Header --------------------------------------------------------------------->

  <!----------------------------------------- Desktop ---------------------------------------->
  <header class="container-fluid">
    <div class="row d-none d-lg-block">
      <div class="col-12 d-flex justify-content-center pt-4 pb-3">
        <img src="public/imagens/logo.png" alt="logótipo" class="logotipo py-0">
      </div>
    </div>

    <div class="row">
      <div class="col-12 d-none d-lg-flex justify-content-center">
        <nav class="navbar navbar-expand-lg background_nav">
          <div class="container-fluid">
            <div class="collapse navbar-collapse d-flex justify-content-center" id="navbarNavDropdown">
              <ul class="navbar-nav">
                <li class="nav-item">
                  <a class="nav-link text-uppercase <?= ($menu_atual == "index") ? "active" : "" ?>" href="index.php">HOME</a>
                </li>
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle text-uppercase <?= ($menu_atual == "empresa") ? "active" : "" ?> <?= ($menu_atual == "filosofia") ? "active" : "" ?> "  href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" id="menu_projetos_empresa">
                    EMPRESA
                  </a>
                  <ul class="dropdown-menu">

                    <?php foreach($empresa as $a): ?>

                      <li><a class="dropdown-item text-uppercase submenu" href="empresa.php?id=<?=$a["id"]?>"> <?= $a["nome"] ?> </a></li>
                      
                      <?php if($a["id"] < count($empresa)): ?>
                        <li class="dropdown-divider"></li>
                      <?php endif ?>

                    <?php endforeach ?>

                  </ul>
                </li>
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle text-uppercase <?= ($menu_atual == "projetos") ? "active" : "" ?> <?= ($menu_atual == "projeto_especifico") ? "active" : "" ?> <?= ($menu_atual == "plantas") ? "active" : "" ?>" href="#" role="button" data-bs-toggle="dropdown"
                    aria-expanded="false" id="menu_projetos_comercializacao">
                    PROJECTOS EM COMERCIALIZAÇÃO
                  </a>
                  <ul class="dropdown-menu">

                    <?php foreach($projetos_dropdown as $p): ?>

                      <li><a class="dropdown-item text-uppercase submenu" href="projetos.php?id=<?=$p["id"] ?>"> <?= $p["nome"] ?> </a></li>
                      
                      <?php if($p["id"] < count($projetos)): ?>
                        <li class="dropdown-divider"></li>
                      <?php endif ?>

                    <?php endforeach ?>
                    
                  </ul>
                </li>
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle text-uppercase <?= ($menu_atual == "portfolio") ? "active" : "" ?> " href="#" role="button" data-bs-toggle="dropdown"
                    aria-expanded="false" id="menu_projetos_portfolio">
                    PORTFÓLIO
                  </a>
                  <ul class="dropdown-menu">

                    <?php foreach($portfolio as $b): ?>

                      <li><a class="dropdown-item text-uppercase submenu" href="portfolio.php?id=<?=$b["id"]?>"> <?= $b["nome"] ?> </a></li>
                      
                      <?php if($b["id"] < count($portfolio)): ?>
                        <li class="dropdown-divider"></li>
                      <?php endif ?>

                    <?php endforeach ?>
                  </ul>
                </li>
                <li class="nav-item">
                  <a class="nav-link text-uppercase <?= ($menu_atual == "contactos") ? "active" : "" ?> " href="contactos.php">CONTACTOS</a>
                </li>
              </ul>
            </div>
          </div>
        </nav>
      </div>
    </div>

    <div class="row d-none d-lg-block">
      <div class="col-12 carousel_position px-0">
        <div id="carousel_banner" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">

            <?php foreach($carousel as $i => $c): ?>

              <div class="carousel-item <?= ($i == 0) ? "active" : "" ?>">
                <img src="<?= $c["imagem"] ?>" class="d-block w-100" alt="<?= $c["imagem"] ?>">
                <div class="carousel-caption d-none d-md-block text-start">
                  <h3><?= $c["titulo"] ?></h3>
                  <hr>
                  <p class="text-light text-uppercase"><?= $c["texto"] ?></p>
                </div>
              </div>

            <?php endforeach ?>

          </div>
        </div>
      </div>
    </div>

    <!----------------------------------------- Mobile ---------------------------------------->

    <div class="row d-lg-none m-auto">
      <div class="col-12 mobile_nav_location text-center d-flex justify-content-center align-items-center px-0" id="nav_localizacao">
        <img src="public/imagens/logo.png" alt="logótipo" class="logotipo_mobile m-auto">
        <nav class="navbar navbar-dark d-block bg-dark nav_mobile" id="nav_mobile">
          <div class="container-fluid nav_icon justify-content-end">
            <button onclick="abrir_menu_mobile()" class="navbar-toggler botao-menu" type="button" data-bs-toggle="collapse" data-bs-target="#navbarToggleExternalContent" aria-controls="navbarToggleExternalContent" aria-expanded="false" aria-label="Toggle navigation">
            </button>
          </div>
        
          <div class="collapse" id="navbarToggleExternalContent" data-bs-theme="dark">
            <div class="bg-dark p-4">
              <ul class="navbar-nav">
                <li class="nav-item">
                  <a class="nav-link text-uppercase active" href="index.php">HOME</a>
                </li>
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle text-uppercase" href="#" role="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    EMPRESA
                  </a>
                  <ul class="dropdown-menu dropdown_mobile_background">

                    <?php foreach($empresa as $a): ?>

                      <li><a class="dropdown-item text-uppercase submenu" href="empresa.php?id=<?=$a["id"]?>"> <?= $a["nome"] ?> </a></li>
                      
                      <?php if($a["id"] < count($empresa)): ?>
                        <li class="dropdown-divider"></li>
                      <?php endif ?>

                    <?php endforeach ?>

                  </ul>
                </li>
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle text-uppercase" href="#" role="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    PROJECTOS EM COMERCIALIZAÇÃO
                  </a>
                  <ul class="dropdown-menu dropdown_mobile_background">

                    <?php foreach($projetos_dropdown as $p): ?>

                      <li><a class="dropdown-item text-uppercase submenu" href="projetos.php?id=<?=$p["id"] ?>"> <?= $p["nome"] ?> </a></li>
                      
                      <?php if($p["id"] < count($projetos)): ?>
                        <li class="dropdown-divider"></li>
                      <?php endif ?>

                    <?php endforeach ?>

                  </ul>
                </li>
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle text-uppercase" href="#" role="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    PORTFÓLIO
                  </a>
                  <ul class="dropdown-menu dropdown_mobile_background">
                    <?php foreach($portfolio as $b): ?>

                      <li><a class="dropdown-item text-uppercase submenu" href="portfolio.php?id=<?=$b["id"]?>"> <?= $b["nome"] ?> </a></li>
                      
                      <?php if($b["id"] < count($portfolio)): ?>
                        <li class="dropdown-divider"></li>
                      <?php endif ?>

                    <?php endforeach ?>
                  </ul>
                </li>
                <li class="nav-item">
                  <a class="nav-link text-uppercase" href="contactos.php">CONTACTOS</a>
                </li>
              </ul>
            </div>
          </div>
        </nav>
      </div>
    </div>
    
    <div class="row d-block d-lg-none">
      <div class="col-12 carousel_position px-0">
        <div id="carousel_banner" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">

            <?php foreach($carousel as $i => $c): ?>

              <div class="carousel-item <?= ($i == 0) ? "active" : "" ?>">
                <img src="<?= $c["imagem"] ?>" class="d-block w-100" alt="<?= $c["imagem"] ?>">
                <div class="carousel-caption d-none d-md-block text-start">
                  <h3><?= $c["titulo"] ?></h3>
                  <hr>
                  <p class="text-light text-uppercase"><?= $c["texto"] ?></p>
                </div>
              </div>

            <?php endforeach ?>
            
          </div>
        </div>
      </div>
    </div>
  </header>
  <!----------------------------------------- /Mobile ---------------------------------------->