<?php
session_start();
include 'conexao.php';
include 'Usuario/user-funcoes.php';
//print_r($_POST);

$login = $_POST["login"];
$senha = $_POST["senha"];
$senha_md5 = md5($senha);


$resultado = logarUsuario($login, $senha, $conn);
//var_dump($resultado["usuario"]["nome"]);

if($resultado["encontrou"]) {
    $_SESSION["logado"] = true;
    $_SESSION["idUsuario"] = $resultado["usuario"]["id_Usuario"];
    $_SESSION["usuario"] = $resultado["usuario"]["nome"];
  //AQUI ELE TEM PERMISSAO PARA ESTAR LOGADO
   header('Location: logado.php');
   
} else {
  //  echo "ERROU O LOGIN OU A SENHA";
    $_SESSION["logado"] = false;
    header('Location: index.php?msg=Erro no login');
    //NAO TEM PERMISSAO
}

//var_dump($_SESSION["logado"]);


?>