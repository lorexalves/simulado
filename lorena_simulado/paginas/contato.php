<?php include_once "../config/gerenciar_uso.php" ?>

<?php

$operacao = $_POST['operacao'] ?? "";
$conexao = mysqli_connect('localhost', 'root', '', 'simulado');

if ($operacao == 'incluir') {
    if ((!empty($_POST['nome'])) && (!empty($_POST['email'])) && (!empty($_POST['assunto'])) && (!empty($_POST['mensagem']))) {
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $assunto = $_POST['assunto'];
        $mensagem = $_POST['mensagem'];

        $sql = "INSERT INTO contato VALUES('','$nome','$email','$assunto','$mensagem');";
        if (mysqli_query($conexao, $sql)) {
            echo '<p class="text-center">Contato feito com sucesso.Aguarde retorno!</p>';
            echo '<p class="text-center"><a href="contato.php"> Voltar</a></p>';
        } else {
            echo '<p>Erro ao entrar em contato.</p>';
            echo '<p class="text-center"><a href="contato.php"> Voltar</a></p>';
        }
    } else {
        echo '<p class="text-center">Mensagem não enviada.<br/>Favor preencher todos os campos.</p>';
        echo '<p class="text-center"><a href="contato.php"> Voltar</a></p>';
    }

    return;
} elseif ($operacao == 'excluir') {
    $codigo = $_POST['codigo'];
    $sql = "DELETE FROM contato WHERE ID=$codigo";
    mysqli_query($conexao, $sql);
    $linhas = mysqli_affected_rows($conexao);
    if ($linhas == 1) {
        echo '<p class="text-center">Mensagem excluida.</p>';
        echo '<p class="text-center"><a href="contato.php"> Voltar</a></p>';
    } else {
        echo '<p class="text-center">Mensagem não enviada.</p>';
        echo '<p class="text-center"><a href="contato.php"> Voltar</a></p>';
    }

    return;
} ?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contato</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .centered {
            height: 100vh;
        }
    </style>
</head>

<body>
    <?php include_once "./nav.php" ?>

    <main class="centered">
        <div class="card">
            <form method="post" action="contato.php">
                <input type="hidden" name="operacao" value="incluir">

                <div class="grupo-input">
                    <label for="nome">Nome: </label>
                    <input type="text" placeholder="Digite aqui" name="nome">
                </div>
                <div class="grupo-input">
                    <label for="email">Email: </label>
                    <input type="text" placeholder="Digite aqui" name="email">
                </div>
                <div class="grupo-input">
                    <label for="assunto">Assunto: </label>
                    <input type="text" placeholder="Digite aqui" name="assunto">
                </div>

                <div class="grupo-input">
                    <label for="mensagem">Mensagem: </label>
                    <input type="text" placeholder="Digite a mensagem" name="mensagem">
                </div>

                <input type="submit" value="Enviar" class="btn-envia">
            </form>
        </div>
    </main>
</body>

</php>