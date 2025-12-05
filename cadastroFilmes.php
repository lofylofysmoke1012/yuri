<?php
include("valida.php");
include("conexao.php");

// Selecionar filmes
$sqlSelect = "SELECT f.id, f.nome, f.ano, f.genero, g.genero AS genero_nome, f.descricao 
              FROM filmes f 
              INNER JOIN generos g ON f.genero = g.id 
              ORDER BY f.nome";
$resultado = $conn->query($sqlSelect);

// Selecionar gêneros
$sqlGeneros = "SELECT id, genero FROM generos ORDER BY genero";
$resultadoGeneros = $conn->query($sqlGeneros);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Filmes</title>
    <link rel="stylesheet" href="style_principal.css?v=1.0">
</head>
<body>


    <!-- MENU HORIZONTAL -->
    <nav class="menu-horizontal">
        <ul>
            <li><a href="principal.php">Início</a></li>
            <li><a href="cadastroUsuarios.php">Cadastro de Usuários</a></li>
            <li><a href="cadastroFilmes.php" class="ativo">Cadastro de Filmes</a></li>
        </ul>
    </nav>

    <!-- CONTAINER -->
    <div class="container">

        <!-- CONTEÚDO -->
        <main class="conteudo">

            <h2>Cadastro de Filmes</h2>

            <div class="card">
                <form method="post" action="inserirFilme.php">

                    <label>Nome:</label>
                    <input type="text" name="nome" required>

                    <label>Ano:</label>
                    <input type="number" name="ano" min="1900" max="2025" required>

                    <label>Gênero:</label>
                    <select name="genero" required>
                        <option value="">Selecione um gênero</option>
                        <?php
                        while ($g = $resultadoGeneros->fetch_assoc()) {
                            echo "<option value='{$g['id']}'>{$g['genero']}</option>";
                        }
                        ?>
                    </select>

                    <label>Descrição:</label>
                    <textarea name="descricao" rows="4" required></textarea>

                    <input type="submit" value="Cadastrar">
                </form>
            </div>

            <?php
            if (isset($_SESSION['mensagem_sucesso'])) {
                echo "<script>alert('" . $_SESSION['mensagem_sucesso'] . "');</script>";
                unset($_SESSION['mensagem_sucesso']);
            }
            ?>

            <!-- LISTA DE FILMES -->
            <div class="card lista-filmes">
                <h3>Filmes Cadastrados</h3>

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Ano</th>
                            <th>Gênero</th>
                            <th>Descrição</th>
                            <th>Alterar</th>
                            <th>Apagar</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        if ($resultado->num_rows > 0) {
                            while ($row = $resultado->fetch_assoc()) {

                                // pegar gêneros novamente para o select de edição
                                $sqlG = "SELECT id, genero FROM generos ORDER BY genero";
                                $generosEdit = $conn->query($sqlG);
                        ?>
                        <tr>

                            <!-- FORM DE ALTERAÇÃO -->
                            <form method="post" action="alterarFilme.php">
                                <input type="hidden" name="idAnterior" value="<?=$row['id'];?>">

                                <td><?=$row['id'];?></td>
                                <td><input type="text" name="nome" value="<?=$row['nome'];?>" required></td>
                                <td><input type="number" name="ano" value="<?=$row['ano'];?>" min="1900" max="2025" required></td>

                                <td>
                                    <select name="genero" required>
                                        <?php
                                        while ($gEdit = $generosEdit->fetch_assoc()) {
                                            $sel = ($gEdit['id'] == $row['genero']) ? "selected" : "";
                                            echo "<option value='{$gEdit['id']}' $sel>{$gEdit['genero']}</option>";
                                        }
                                        ?>
                                    </select>
                                </td>

                                <td><input type="text" name="descricao" value="<?=$row['descricao'];?>" required></td>

                                <td>
                                    <button type="submit" class="btn-alterar">Alterar</button>
                                </td>
                            </form>

                            <!-- FORM DE EXCLUSÃO -->
                            <form method="post" action="apagarFilme.php">
                                <input type="hidden" name="id" value="<?=$row['id'];?>">
                                <td>
                                    <button type="submit" class="btn-apagar"
                                        onclick="return confirm('Tem certeza que deseja apagar este filme?');">
                                        Apagar
                                    </button>
                                </td>
                            </form>

                        </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='7'>Nenhum filme cadastrado</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </main>

    </div>

</body>
</html>
