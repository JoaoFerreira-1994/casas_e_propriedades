<?php

function get_carousel(){
  $resultado = select_sql("SELECT * FROM carousel");
  return $resultado;
}

?>