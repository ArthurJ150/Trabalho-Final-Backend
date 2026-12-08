<?php
$servername = "localhost";
$user = "root";
$password = "";
$basedados = "controle_de_estoque";

$conn = mysqli_connect($servername, $user, $password, $basedados);

//var_dump($conexao);
if(!$conn)
    die("Falha de conexão: " . mysqli_connect_error());


?>