<?php

include_once "../config/gerenciar_uso.php";
include_once '../config/config.php';

?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Login</title>
    <link href="style.css" rel="stylesheet" />
</head>

<body>
    <?php include_once "./nav.php" ?>

    <main class="centered mt">
        <div class="card-container">
            <?php
            $dados = Consulta("SELECT * FROM questionario");
            foreach ($dados as $dado) { ?>
                <div class="card">
                    <h2 class="titulo-principal"><?= $dado['titulo'] ?></h2>

                    <p>Número de questões: <?= $dado['numerodequestoes'] ?></p>
                    <p><?= $dado['descricao'] ?></p>

                    <br>
                    <form action="responder.php" method="post">
                        <input type="hidden" name="questionario" value='<?= $dado['idquestionario'] ?>'>
                        <input type="submit" name="responder" value="Responder" class="btn-envia">
                    </form>
                </div>
            <?php } ?>
        </div>
    </main>
</body>

</html>