<?php

function get_portfolio(){
  $resultado = select_sql("SELECT * FROM portfolio");
  return $resultado;
}

function get_portfolio_especifico($id){
  $resultado = select_sql_unico("SELECT * FROM portfolio WHERE id= $id LIMIT 1");
  return $resultado;
}

function get_imagens_pagina_portfolio($id, $pagina){
  $elementos_por_pagina = 8;
  $total = get_total_imagens($id);
  $total_paginas = ceil($total / $elementos_por_pagina);

  $resultado = select_sql_unico("SELECT imagens FROM portfolio WHERE id=$id");
  $imagens = json_decode($resultado["imagens"]);

  return array_slice($imagens, (($pagina-1) * ($elementos_por_pagina)), $elementos_por_pagina);
}

function get_total_imagens_portfolio($id){
  $resultado = select_sql_unico("SELECT imagens FROM portfolio WHERE id=$id");
  $imagens = json_decode($resultado["imagens"]);
  return count($imagens);
}

?>