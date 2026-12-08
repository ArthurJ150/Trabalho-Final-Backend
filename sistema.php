<?php
$SITE_URL = "/backend/trabalho definitivo/";
//define('SITE_URL', "/tsi/prototipo/");

$SITE_TITULO = "Acervo - Controle de Materiais";
$SITE_MENU = [
    "Entrar" => [$SITE_URL."index.php", '<ion-icon name="log-in-outline"></ion-icon>']
];

$SITE_MENU_LOGADO = [
    "Principal" => [$SITE_URL."logado.php", '<ion-icon name="home-outline"></ion-icon>'],
    "Usuário" => [$SITE_URL."Usuario/user.php", '<ion-icon name="people-outline"></ion-icon>'],
    "Categoria" => [$SITE_URL."Categoria/categoria.php", '<ion-icon name="pricetags-outline"></ion-icon>'],
    "Objeto" => [$SITE_URL."Objeto/objeto.php", '<ion-icon name="cube-outline"></ion-icon>'],
    "Sair" => [$SITE_URL."sair.php", '<ion-icon name="log-out-outline"></ion-icon>']
];

function acessoRestrito($destino = "index.php") {    
    if(isset($_SESSION["logado"]))
        $logado = $_SESSION["logado"];
    else
        $logado = false;

    //if($logado != true)
    if(!$logado)   
        header("Location: $destino");
}

function criaCard($titulo, $conteudo) {
    return ' <div class="card">
            <div class="titulo">'.$titulo.'</div>
            <div class="conteudo">'.$conteudo.'</div>
        </div>';
}

function criaHeader($titulo = "Acervo - Controle de Materiais", $logado = false) {
    global $SITE_URL;

    echo '<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>'.$titulo.'</title>
    <link rel="stylesheet" href="'.$SITE_URL.'style.css">
</head>
<body>  
  <header>
        <a class="brand" href="'.$SITE_URL.( $logado ? 'logado.php' : 'index.php').'" aria-label="Início do Acervo">
            <img class="logo-php" src="'.$SITE_URL.'img/logo_php.png" alt="">
            <span class="brand-name">Acervo</span>
        </a>

        '.criaMenu($logado).'
        
    </header>';
}

function criaPagina() {
    include_once __DIR__.'/conexao.php';

    $totalObjetos = 0;
    $disponiveis = 0;
    $emprestados = 0;
    $vendidos = 0;
    $porCategoria = [];

    $resultado = mysqli_query($conn, "SELECT COALESCE(SUM(quantidade), 0) AS total FROM objeto");
    if($resultado && mysqli_num_rows($resultado) > 0) {
        $dado = mysqli_fetch_assoc($resultado);
        $totalObjetos = $dado["total"];
    }

    $resultado = mysqli_query($conn, "SELECT COALESCE(SUM(quantidade), 0) AS total FROM objeto WHERE situacao = 'disponivel'");
    if($resultado && mysqli_num_rows($resultado) > 0) {
        $dado = mysqli_fetch_assoc($resultado);
        $disponiveis = $dado["total"];
    }

    $resultado = mysqli_query($conn, "SELECT COALESCE(SUM(quantidade), 0) AS total FROM objeto WHERE situacao = 'emprestado'");
    if($resultado && mysqli_num_rows($resultado) > 0) {
        $dado = mysqli_fetch_assoc($resultado);
        $emprestados = $dado["total"];
    }

    $resultado = mysqli_query($conn, "SELECT COALESCE(SUM(quantidade), 0) AS total FROM objeto WHERE situacao = 'vendido'");
    if($resultado && mysqli_num_rows($resultado) > 0) {
        $dado = mysqli_fetch_assoc($resultado);
        $vendidos = $dado["total"];
    }

    $sql = "SELECT categoria.categoria, COALESCE(SUM(objeto.quantidade), 0) AS total
            FROM categoria
            LEFT JOIN objeto ON objeto.id_categoria = categoria.id_categoria
            GROUP BY categoria.id_categoria, categoria.categoria
            ORDER BY categoria.categoria";
    $resultado = mysqli_query($conn, $sql);
    if($resultado) {
        while($linha = mysqli_fetch_assoc($resultado)) {
            $porCategoria[] = $linha;
        }
    }

    echo '    <main class="flex-col-center dashboard">
        <h1>Controle do Acervo</h1>
        <p>Bem-vindo, '.$_SESSION["usuario"].'</p>
        <div class="cards">';
    echo criaCard("Total de unidades", $totalObjetos);
    echo criaCard("Disponíveis", $disponiveis);
    echo criaCard("Emprestadas", $emprestados);
    echo criaCard("Vendidas", $vendidos);
    echo '  </div>
        <h2>Quantidade por categoria</h2>
        <table>
            <tr><th>Categoria</th><th>Unidades</th></tr>';
    foreach($porCategoria as $categoria) {
        echo '<tr><td>'.$categoria["categoria"].'</td><td>'.$categoria["total"].'</td></tr>';
    }
    echo '  </table>
    </main>';
}


function criaMain() {    
    echo '    <main class="flex-row-center">           
        '.criaCard("Usuários", "Nome e função de cada usuário").'
        '.criaCard("Categorias", "Organização dos materiais").'
        '.criaCard("Objetos", "Nome, quantidade e situação").'
    </main>';
}


function criaConsultaPINTEREST() {    
    echo '    <main class="flex-row-center">
            <form action="https://br.pinterest.com/search/pins/" method="GET">
    <div>
        <label for="nome">Pesquise aqui:</label>
        <input type="text" name="q" />
    </div>
    <div>
        <input type="submit" value="Enviar" />
    </div>
    </form>
    </main>';
}


function criaConsultaGoogle() {    
    echo '    <main class="flex-row-center">
            <form action="https://www.google.com/search" method="GET">
    <div>
        <label for="nome">Pesquise aqui:</label>
        <input type="text" name="q" />
    </div>
    <div>
        <input type="submit" value="Enviar" />
    </div>
    </form>
    </main>';
}

function criaFormulario() {    
    echo '<main class="flex-row-center">
            <form action="logar.php" method="POST">
    <div class="login-box">
        <label for="login">Acesse o Acervo:</label>
        <input id="login" type="text" placeholder="Nome" name="login" required />
        <input type="password" placeholder="Senha" name="senha" required />
        <input type="submit" value="Entrar" />
    </div>
    </form>
    </main>';
}

function criaFooter() {
    echo '  
    <footer class="flex-row-center">Acervo - Sistema de Controle de Materiais</footer>


    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>     
</body>
</html>';
}

function estaAtivo($linkAtual, $linkCriado) {
    if($linkAtual === limpaURL($linkCriado))
        return 'btn-ativo';
    else
        return '';
}

function criaMenu($logado = false) {
    global $SITE_MENU;
    global $SITE_MENU_LOGADO;
    
    if($logado == true)
        $criandoMenu = $SITE_MENU_LOGADO;
    else 
        $criandoMenu = $SITE_MENU;


    $linkAtual = limpaURL($_SERVER["PHP_SELF"]);
    $menu = "";
    foreach ($criandoMenu as $titulo => $link) {
        //print_r($links);
        $menu .= "<p><a class='btn-n ".estaAtivo($linkAtual, $link[0])."' href='$link[0]'>$link[1] $titulo</a> </p>";
    }

    return $menu;

/*
    $ativaIndex = "";
    if($link == "index.php") $ativaIndex = "ativo";

    $ativaDesenvolvedor = "";
    if($link == "desenvolvedor.php") $ativaDesenvolvedor = "ativo";

     $ativaContato = "";
    if($link == "contato.php") $ativaContato = "ativo";

    return "
        <p><a class='btn-n ".$ativaIndex."' href=index.php>Principal</a></p>
        <p><a class='btn-n ".$ativaDesenvolvedor."' href='desenvolvedor.php' class='btn ativo'>Desenvolvedor</a></p>
        <p><a class='btn-n' href='teste.php?turma=tsi&ano=2025&obs=vaibancarchurrasco'>Teste</a></p>
        <p><a class='btn-n ". $ativaContato."' href='contato.php'>Prof. Miltin</a></p>";
    */
}

function limpaURL($url) {
    //echo $_SERVER["PHP_SELF"];
    return substr($url, strripos($url, '/')+1);
}

//criaHeader();
//criaMain();
//criaFooter();
//imprimirMenu();

function registraNavegacao() {
if(!isset($_SESSION["historico"]))
  $_SESSION["historico"] = [];

  $_SESSION["historico"][] =  limpaURL($_SERVER["REQUEST_URI"]);
}

?>