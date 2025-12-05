
<?php
include("valida.php");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel</title>
    <link rel="stylesheet" href="style_principal.css?v=1.0">
</head>
<body>
    <!-- BARRA SUPERIOR -->
    <div class="topo">
    <div class="logo">
        <?php echo "Olá " . $_SESSION['nome'] . "!"; ?>
    </div>

    <div class="logout">
        <a href="logout.php">Sair</a>
    </div>
</div>
<!-- MENU HORIZONTAL — FICA AQUI -->
<nav class="menu-horizontal">
    <ul>
        <li><a href="principal.php">Início</a></li>
        <li><a href="cadastroUsuarios.php">Cadastro de Usuários</a></li>
        <li><a href="cadastroFilmes.php">Cadastro de Filmes</a></li>
    </ul>
</nav>
<!-- CONTAINER GERAL -->
<div class="container">

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="conteudo">
        <div class="card">
            Conteúdo Principal
        </div>
    </main>
    <!-- SIDEBAR DIREITA -->
    <aside class="rightbar">
        <div class="box">
            Área para avisos, contatos, etc.
        </div>
    </aside>
</div>
</body>
</html>