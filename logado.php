<?php
session_start();
include 'sistema.php';


acessoRestrito("index.php");

    criaHeader("Logado", $_SESSION["logado"]);
    criaPagina();
    criaFooter();


registraNavegacao();
?>