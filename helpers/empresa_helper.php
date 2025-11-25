<?php

function get_empresa(){
  $resultado = select_sql("SELECT * FROM empresa");
  return $resultado;
}

function get_empresa_caracteristica($id){
  $resultado = select_sql_unico("SELECT * FROM empresa WHERE id=$id");
  return $resultado;
}

?>
