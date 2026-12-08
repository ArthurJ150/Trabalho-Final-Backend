<?php
include 'sistema.php';

$msg = @$_GET["msg"];

echo $msg;

criaHeader();
//criaMain();
criaFormulario();
criaFooter();
?>