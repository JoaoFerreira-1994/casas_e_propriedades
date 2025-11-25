<?php

function get_todos_predios(){
  $resultado = select_sql("SELECT * FROM predios");
  return $resultado;
}

function get_todos_predios_pai($id_projeto){
  $resultado= select_sql("SELECT * FROM predios WHERE id_projeto = $id_projeto");
  return $resultado;
}

function get_predio_especifico($id){
  $resultado = select_sql_unico("SELECT * FROM predios WHERE id= $id LIMIT 1");
  return $resultado;
}

function get_todos_predios_home(){
  $resultado = select_sql("SELECT * FROM predios WHERE mostrar_na_home=1");
  return $resultado;
}

function get_imagens_pagina($id, $pagina){
  $elementos_por_pagina = 4;
  $total = get_total_imagens($id);
  $total_paginas = ceil($total / $elementos_por_pagina);

  $resultado = select_sql_unico("SELECT imagens FROM predios WHERE id=$id");
  $imagens = json_decode($resultado["imagens"]);

  return array_slice($imagens, (($pagina-1) * ($elementos_por_pagina)), $elementos_por_pagina);
}

function get_total_imagens($id){
  $resultado = select_sql_unico("SELECT imagens FROM predios WHERE id=$id");
  $imagens = json_decode($resultado["imagens"]);
  return count($imagens);
}
?>
