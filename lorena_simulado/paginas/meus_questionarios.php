<?php

include_once "../config/gerenciar_uso.php";
include_once '../config/config.php';

?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <link href="style.css" rel="stylesheet" />

    <title>Login</title>
</head>

<body>
    <?php include_once "./nav.php" ?>
    <main class="centered mt">
        <?php
        if (isset($_POST['idquestionario'])) {
            if (Consulta("SELECT COUNT(*) FROM notas WHERE Usuario_idUsuario = {$_COOKIE['idusuario']} AND questionario_idquestionario = {$_POST['idquestionario']}")[0]['COUNT(*)'] == 0) {
                InserirExcluir("INSERT INTO notas VALUES (?, ?, ?)", "iii", [$_COOKIE['idusuario'], $_POST['idquestionario'], $_POST['pontuacao']]);
            } else {
                InserirExcluir("UPDATE notas SET acertos = ? WHERE Usuario_idUsuario = ? AND questionario_idquestionario = ?", "iii", [$_POST['pontuacao'], $_COOKIE['idusuario'], $_POST['idquestionario']]);
            }
        }
        ?>

        <?php
        $dados = Consulta("SELECT * FROM questionario INNER JOIN notas ON notas.questionario_idquestionario = questionario.idquestionario WHERE notas.Usuario_idUsuario = {$_COOKIE['idusuario']}");
        foreach ($dados as $dado) { ?>
            <div class="card">
                <span>
                    <h1><?= $dado['titulo'] ?></h1>
                    <br>

                    <p>Número de questões: <?= $dado['numerodequestoes'] ?></p>
                    <p>Número de acertos: <?= $dado['acertos'] ?> (<?= $dado['acertos'] / $dado['numerodequestoes'] * 100 ?>%)</p>
                    <p><?= $dado['descricao'] ?></p>
                    <br>

                    <form action="responder.php" method="post">
                        <input type="hidden" name="questionario" value='<?= $dado['idquestionario'] ?>'>
                        <input type="submit" name="responder" value="Responder novamente" class="btn-envia">
                    </form>
                </span>
            </div>
        <?php  } ?>
    </main>
</body>

</html>