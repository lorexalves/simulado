<?php

include_once "../config/gerenciar_uso.php";
include_once '../config/config.php';

if (isset($_POST['Cadastrar'])) {
    InserirExcluir("INSERT INTO materia VALUES(?,?)", "is", ['', $_POST['materia']]);
    $valor = 'Matéria criada com sucesso';
}

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">

    <title>Matérias</title>
</head>

<body>
    <?php include_once "./nav.php" ?>

    <main class="centered">
        <div class="card">
            <form method="post" action="materia.php">
                <h2 class="titulo-principal">Matérias</h2>

                <?php if (isset($valor)) : ?>
                    <div class="alerta">
                        <?= $valor ?>
                    </div>
                <?php endif; ?>

                <input type="hidden" name="operacao" value="incluir">

                <div class="grupo-input">
                    <label for="materia">Nome: </label>
                    <input name="materia" required></input>
                </div>

                <input type="submit" value="Cadastrar" name="Cadastrar" class="btn-envia">
            </form>
        </div>
    </main>

</body>

</html>