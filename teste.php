<?php
session_start();


print_r($_SESSION);


/*
//print_r($_SERVER);
//print_r($_GET);
//echo $_GET["nomeCompleto"];
$SITE_MENU = [
    "Principal" => "index.php",
    "Desenvolvedor" => "desenvolvedor.php",
    "Teste" => "teste.php",
    "Barbara" => "barbara.php",
    "Contato" => "contato.php"
];

<p><a class='btn-n' href='desenvolvedor.php' class='btn ativo'>Desenvolvedor</a></p>
$menu = "";
foreach ($SITE_MENU as $titulo => $link) {
    //print_r($links);
    $menu .= "<p><a class='btn-n' href='$link' class='btn ativo'>$titulo</a></p>";
}

echo $menu;


print_r($SITE_MENU);
/*
$turma = $_GET["turma"];
$ano = $_GET["ano"];
$obs = $_GET["obs"];
*/

//$video = $_GET["v"];
//echo $video;

//echo $_SERVER["REQUEST_URI"];

//$texto =  $_SERVER["REQUEST_URI"];
//echo $texto;
//echo "<br>";

//echo stripos($texto, 'i');
//echo strripos($texto, "/");
//echo substr($texto, strripos($texto, '/')+1);
/*
$textinho = substr($texto, strripos($texto, '/')+1);
$resultado;
if($textinho == "teste.php") {
    $resultado = "acertou";
} else
{
    $resultado = "errou";
}

echo $resultado;
*/
?>