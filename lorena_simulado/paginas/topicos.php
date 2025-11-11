<?php

include_once "../config/gerenciar_uso.php";
include_once '../config/config.php';

if (isset($_POST['cadastrar'])) {
    $valores = ['', $_POST['topico'], $_POST['materia']];
    InserirExcluir("INSERT INTO topicos VALUES(?,?,?)", "iss", $valores);
    $valor = 'Tópico criado com sucesso';
}

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tópicos</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include_once "./nav.php" ?>

    <main class="centered">
        <div class="card">
            <form method="post" action="topicos.php">
                <h2 class="titulo-principal">Tópicos</h2>

                <?php if (isset($valor)) : ?>
                    <div class="alerta">
                        <?= $valor ?>
                    </div>
                <?php endif; ?>

                <input type="hidden" name="operacao" value="incluir">
                <div class="grupo-input" required>
                    <label for="tópico">Nome: </label>
                    <input name="topico"></input>
                </div>

                <div class="grupo-input">
                    <label for="materia">Matéria: </label>
                    <select name="materia" id="materia" required>
                        <?php
                        include_once "./paginas/config.php";
                        $con = Consulta("SELECT * FROM materia");
                        foreach ($con as $dado) { ?>
                            <option value="<?= $dado['idMateria'] ?>"><?= $dado['materia'] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <input type="submit" value="Cadastrar" name="cadastrar" class="btn-envia">
            </form>
        </div>
    </main>
</body>

</html>