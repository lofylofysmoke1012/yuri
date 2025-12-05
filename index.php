<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style_index.css?v=1.0">
</head>
<body>

    <?php
        if (isset($_SESSION['mensagem_erro'])) {
            echo "<script>alert('" . $_SESSION['mensagem_erro'] . "');</script>";
            unset($_SESSION['mensagem_erro']);
        }
    ?>

    <div class="login-container">

        <div class="card-login">
            <h2>Acessar Conta</h2>

            <form method="POST" action="login.php">

                <label>CPF</label>
                <input type="text" name="cpf" required>

                <label>Senha</label>
                <input type="password" name="senha" required>

                <button type="submit" class="btn-login">Entrar</button>
            </form>

        </div>

    </div>

</body>
</html>
