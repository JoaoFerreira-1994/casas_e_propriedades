<?php

function get_informacoes_legais(){
  $resultado = select_sql("SELECT * FROM informacoes");
  return $resultado;
}

?>
