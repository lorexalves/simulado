<?php

include_once "./config/gerenciar_uso.php";
include_once './config/config.php';

if (isset($_POST['Cadastrar'])) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = ($_POST['senha']);
    if ($email == "" || $email == null) {
        $valor2 = 'o campo E-mail deve ser preenchido';
    } else {
        if (Consulta("SELECT COUNT(*) FROM usuario WHERE email = '$email'")[0]['COUNT(*)'] > 0) {
            $valor2 = 'E-mail já cadastrado';
        } else {
            InserirExcluir(
                "INSERT INTO usuario VALUES(?, ?, ?, ?, ?, ?)",
                "issssi",
                ['', $nome, $email, $senha, $_POST['telefone'], $_POST['tipo']]
            );
            setcookie("email", $email, time() + 30 * 60, "/");
            setcookie("idusuario", Consulta("SELECT idusuario FROM usuario WHERE email = '$email'")[0]['idusuario'], time() + 30 * 60, "/");
            setcookie('tipo', $_POST['tipo'], time() + 30 * 60, "/");
            header("Location: ./paginas/pagInicial.php");
        }
    }
}


if (isset($_POST['Entrar'])) {
    $email = $_POST['email'];
    $senha = ($_POST['senha']);
    if ($email == "" || $email == null || $_POST['senha'] == "" || $_POST['senha'] == null) {
        $valor = 'Os campos devem ser preenchidos';
    } else {
        if (Consulta("SELECT COUNT(*) FROM usuario WHERE email = '$email' AND senha = '$senha'")[0]['COUNT(*)'] > 0) {
            setcookie("email", $email, time() + 30 * 60, "/");
            setcookie("idusuario", Consulta("SELECT idusuario FROM usuario WHERE email = '$email'")[0]['idusuario'], time() + 30 * 60, "/");
            setcookie('tipo', Consulta("SELECT tipo_usuario_idtipo_usuario FROM usuario WHERE email = '$email'")[0]['tipo_usuario_idtipo_usuario'], time() + 30 * 60, "/");
            header("Location: ./paginas/pagInicial.php");
        } else {
            $valor = 'Usuário ou senha incorretos';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="./paginas/biologia1.jpg">
    <link rel="stylesheet" href="paginas/style.css" />

    <title>Login</title>
</head>

<body>
    <?php include_once "paginas/nav.php" ?>

    <main class="centered">
        <form class="card" action="#" method="post" data-form="login">
            <h2>LOGIN</h2>

            <?php if (isset($valor)) : ?>
                <div class="alerta">
                    <?= $valor ?>
                </div>
            <?php endif; ?>

            <div class="grupo-input">
                <label for="email">E-mail: </label>
                <input name="email" type="text" placeholder="Seu e-mail">
            </div>

            <div class="grupo-input">
                <label for="senha">Senha: </label>
                <input name="senha" type="password" min='8' placeholder="No mínimo 8 caracteres">
            </div>

            <input type="submit" value="Entrar" name="Entrar" class="btn-envia">
            <button type="button" data-form="cadastro">Cadastre-se</button>
        </form>

        <form class="card" action="#" method="post" style="display: none;" data-form="cadastro">
            <h2>CADASTRO</h2>

            <?php if (isset($valor2)) : ?>
                <div class="alerta">
                    <?= $valor2 ?>
                </div>
            <?php endif; ?>

            <div class="grupo-input">
                <label for="nome">Nome: </label>
                <input type="text" id="nome" name="nome" placeholder="Digite seu nome">
            </div>

            <div class="grupo-input">
                <label for="email">Email: </label>
                <input type="text" id="email" name="email" placeholder="Digite seu e-mail">
            </div>

            <div class="grupo-input">
                <label for="senha">Senha: </label>
                <input name="senha" type="password" min='8' placeholder="No mínimo 8 caracteres">
            </div>

            <div class="grupo-input">
                <label for="telefone">Telefone: </label>
                <input type="text" id="telefone" name="telefone" placeholder="Digite seu nº de telefone">
            </div>

            <div class="grupo-input">
                <label for="tipo">Tipo de usuário:</label>
                <select name="tipo" id="tipo">
                    <?php
                    include_once "./paginas/config.php";
                    $con = Consulta("SELECT * FROM tipo_usuario");
                    foreach ($con as $dado) { ?>
                        <option value="<?= $dado['idtipo_usuario'] ?>"><?= $dado['tipo'] ?></option>
                    <?php } ?>
                </select>
            </div>

            <input type="submit" value="Cadastrar" name="Cadastrar" class="btn-envia">
            <button type="button" data-form="login">Entrar</button>
        </form>
    </main>

    <script>
        const btns = document.querySelectorAll("button[data-form]");
        const forms = document.querySelectorAll("form");

        btns.forEach(function(btn) {
            btn.addEventListener("click", function() {
                const formParaAparecer = btn.getAttribute("data-form");

                forms.forEach(function(form) {
                    const tipoForm = form.getAttribute("data-form");

                    if (tipoForm == formParaAparecer) {
                        form.style.display = "grid";
                    } else {
                        form.style.display = "none";
                    }
                })
            })
        })
    </script>
</body>

</html>