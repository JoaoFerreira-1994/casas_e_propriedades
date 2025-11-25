  <footer class="container-fluid background_nav">
    <div class="row m-auto">
      <div class="col-12 d-flex justify-content-center px-0">
        <nav class="navbar navbar-expand-lg d-none d-lg-block">
          <div class="container-fluid">
            <div class="collapse navbar-collapse d-flex justify-content-center" id="navbarNavDropdown">
              <ul class="navbar-nav">
                <li class="nav-item">
                  <a class="nav-link text-uppercase active margin_nav_right" href="#">HOME</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link text-uppercase" onclick="abrir_menu_delay_emp()" href="#">EMPRESA</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link text-uppercase margin_nav" onclick="abrir_menu_delay()"  href="#">PROJECTOS EM COMERCIALIZAÇÃO</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link text-uppercase" onclick="abrir_menu_delay_port()" href="#">PORTFÓLIO </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link text-uppercase margin_nav_left" href="contactos.php">CONTACTOS</a>
                </li>
              </ul>
            </div>
          </div>
        </nav>
      </div>
    </div>
    <div class="row m-auto">
      <div class="col-12 m-auto">
        <h1 class="contactos">Contactos</h1>
      </div>
    </div>

    <div class="row d-flex justify-content-center m-auto d-none d-lg-flex">
      <div class="col-3 padding_morada">
        <h3 class="informações_gerais_titulo">Morada</h3>
        <p class="informações_gerais"><?= $contactos["morada"] ?></p>
      </div>

      <div class="col-3 padding_telefone">
        <h3 class="informações_gerais_titulo">Telefone</h3>
        <p class="informações_gerais"><?= $contactos["email"] ?></p>
      </div>

      <div class="col-3">
        <h3 class="informações_gerais_titulo">E-mail</h3>
        <p class="informações_gerais"><?= $contactos["telefone"] ?></p>
      </div>
    </div>

    <!-----------------------------------------Mobile ---------------------------------------->

    <div class="row d-flex justify-content-center d-inline d-lg-none margin_mobile">
      <div class="col-12 text-center">
        <h3 class="informações_gerais_titulo">Morada</h3>
        <p class="informações_gerais"><?= $contactos["morada"] ?></p>
      </div>
    </div>

    <div class="row d-flex justify-content-center d-inline d-lg-none"></div>
      <div class="col-12 text-center d-inline d-lg-none">
        <h3 class="informações_gerais_titulo">Telefone</h3>
        <p class="informações_gerais"><?= $contactos["email"] ?></p>
      </div>
    </div>

    <div class="row d-flex justify-content-center d-inline d-lg-none"></div>
      <div class="col-12 text-center d-inline d-lg-none">
        <h3 class="informações_gerais_titulo">E-mail</h3>
        <p class="informações_gerais"><?= $contactos["telefone"] ?></p>
      </div>
    </div>

    <!----------------------------------------- /Mobile ---------------------------------------->



    <div class="row divisoria_padd m-auto">
      <div class="col-lg-8 col-11 border border-bottom border-danger m-auto">
      </div>
    </div>
    
    <div class="row m-auto">
      <div class="col-12 d-flex justify-content-center">
        <a href="<?= $contactos["facebook"] ?>" target="_blank">
          <img src="public/imagens/redes_sociais/facebook-branco.svg" class="logo_facebook" alt="">
        </a>

        <a  href="informacoes_legais.php?id=2" target="_blank">
          <img src="public/imagens/ralc.svg" class="logo_ralc" alt="logo_ralc">
        </a>
      </div>
    </div>

    <div class="row cookies_copyright cookies_margens">
      <div class="col-12 d-flex justify-content-center">
        <a href="informacoes_legais.php?id=1" class="text-light text-decoration-none">Politica de Cookies</a>
      </div>
    </div>

    <div class="row copy_margens d-none d-lg-inline">
      <div class="col-12 d-flex justify-content-center">
        <p>Copyright © Grupo MediaMaster.Todos os direitos reservados.</p>
      </div>
    </div>

    <!------------------------ Mobile ------------------------>

    <div class="row copy_margens d-inline d-lg-none">
      <div class="col-12 d-flex justify-content-center">
        <p>Copyright © Grupo MediaMaster.Todos os direitos reservados.</p>
      </div>
    </div>

    <!------------------------ /Mobile ------------------------>

  </footer>