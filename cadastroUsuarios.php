<?php
include("valida.php");
include("conexao.php");

// Selecionar usuários
$sqlSelect = "SELECT cpf, nome, senha FROM usuarios ORDER BY nome";
$resultado = $conn->query($sqlSelect);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Usuários</title>
    <link rel="stylesheet" href="style_principal.css?v=1.0">
</head>
<body>
    <!-- MENU HORIZONTAL -->
    <nav class="menu-horizontal">
        <ul>
            <li><a href="principal.php">Início</a></li>
            <li><a href="cadastroUsuarios.php" class="ativo">Cadastro de Usuários</a></li>
            <li><a href="cadastroFilmes.php">Cadastro de Filmes</a></li>
        </ul>
    </nav>

    <!-- CONTAINER -->
    <div class="container">

        <!-- CONTEÚDO -->
        <main class="conteudo">

            <h2>Cadastro de Usuários</h2>

            <div class="card">
                <form method="post" action="inserirUsuario.php">

                    <label>CPF:</label>
                    <input type="text" name="cpf" required>

                    <label>Nome:</label>
                    <input type="text" name="nome" required>

                    <label>Senha:</label>
                    <input type="password" name="senha" required>

                    <input type="submit" value="Cadastrar">
                </form>
            </div>

            <?php
            if (isset($_SESSION['mensagem_sucesso'])) {
                echo "<script>alert('" . $_SESSION['mensagem_sucesso'] . "');</script>";
                unset($_SESSION['mensagem_sucesso']);
            }
            ?>

            <!-- LISTA DE USUÁRIOS -->
            <div class="card lista-usuarios">
                <h3>Usuários Cadastrados</h3>

                <table>
                    <thead>
                        <tr>
                            <th>CPF</th>
                            <th>Nome</th>
                            <th>Senha</th>
                            <th>Alterar</th>
                            <th>Apagar</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        if ($resultado->num_rows > 0) {
                            while ($row = $resultado->fetch_assoc()) {
                        ?>
                        <tr>

                            <!-- FORM DE ALTERAÇÃO -->
                            <form method="post" action="alterarUsuario.php">
                                <input type="hidden" name="cpfAnterior" value="<?=$row['cpf'];?>">

                                <td><input type="text" name="cpf" value="<?=$row['cpf'];?>" required></td>
                                <td><input type="text" name="nome" value="<?=$row['nome'];?>" required></td>
                                <td><input type="text" name="senha" value="<?=$row['senha'];?>" required></td>

                                <td>
                                    <button type="submit" class="btn-alterar">Alterar</button>
                                </td>
                            </form>

                            <!-- FORM DE EXCLUSÃO -->
                            <form method="post" action="apagarUsuario.php">
                                <input type="hidden" name="cpf" value="<?=$row['cpf'];?>">

                                <td>
                                    <button type="submit" class="btn-apagar"
                                        onclick="return confirm('Deseja realmente apagar este usuário?');">
                                        Apagar
                                    </button>
                                </td>
                            </form>

                        </tr>
                        <?php
                            }
                        } else {
                            echo "<tr><td colspan='5'>Nenhum usuário cadastrado</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

        </main>
    </div>

</body>
</html>
