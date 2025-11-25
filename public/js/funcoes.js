function abrir_menu_mobile(){
  let botao = document.querySelector("#nav_mobile .botao-menu");
  botao.classList.toggle("active");
}


function scroll_automatico(){
  document.querySelector("header").scrollIntoView();
}

function verificar_scroll(){
  if(menu_atual != "home"){scroll_automatico();}
}


function abrir_menu_delay(){
  setTimeout(function(){menu_projetos_comercializacao.click();},2)
}

function abrir_menu_delay_port(){
  setTimeout(function(){menu_projetos_portfolio.click();},2)
}

function abrir_menu_delay_emp(){
  setTimeout(function(){menu_projetos_empresa.click();},2)
}

window.addEventListener("load", verificar_scroll);

function abrir_popup(id){
  window.open(
    `http://localhost/casas_e_propriedades/public/filemanager/dialog.php?field_id=${id}&popup=1`,
    "Gestor de Ficheiros",
    "width=850,height=600"
  );

}
