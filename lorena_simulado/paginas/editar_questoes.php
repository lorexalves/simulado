<?php

include_once "../config/gerenciar_uso.php";
include_once '../config/config.php';

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questões</title>
    <link rel="stylesheet" href="style.css">

</head>

<body>
    <?php include_once "./nav.php" ?>

    <main class="centered mt">
        <div class="card">
            <?php
            if (isset($_POST['update'])) {
                InserirExcluir(
                    "UPDATE questoes SET questao = ?, Topicos_idTopicos = ? WHERE idQuestoes = ?",
                    "sii",
                    [$_POST['questao'], $_POST['topicos'], $_POST['idenunciado']]
                );

                for ($i = 0; $i < ((sizeof($_POST) - 4) / 2) - 1; $i++) {
                    if (isset($_POST['resposta' . $i]) && isset($_POST['idresposta' . $i])) {
                        $valor = ($_POST['idresposta' . $i] == $_POST['respostacorreta']) ? 1 : 0;
                        InserirExcluir(
                            "UPDATE respostas SET resposta = ?, valor = ? WHERE idrespostas = ?",
                            "sii",
                            [$_POST['resposta' . $i], $valor, $_POST['idresposta' . $i]]
                        );
                    }
                }
            } ?>

            <form action="./editar_questoes.php" method="post">
                <input type="hidden" name="update" value="update">

                <?php
                $dados = Consulta("SELECT * FROM questoes WHERE idquestoes = {$_POST['idenunciado']}");

                foreach ($dados as $dado) {
                ?>
                    <div class="grupo-input">
                        <input type="hidden" name="idenunciado" value="<?= $dado['idquestoes'] ?>">
                        <label for="enunciado">Enunciado:</label>
                        <textarea name="questao" id="enunciado" cols="30" rows="10"><?= $dado['questao'] ?></textarea>
                    </div>

                    <div class="grupo-input">
                        <label for="topicos">Topicos</label>
                        <select name="topicos" id="topicos">
                            <?php
                            $topicos = Consulta("SELECT * FROM topicos");
                            foreach ($topicos as $topico) { ?>
                                <option value="<?= $topico['idTopicos'] ?>" <?= $topico['idTopicos'] == $dado['Topicos_idTopicos'] ? 'selected' : '' ?>><?= $topico['topico'] ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="grupo-input" id="respostas">
                        <?php
                        $dados2 = Consulta("SELECT * FROM questoes INNER JOIN respostas ON respostas.questoes_idquestoes = questoes.idquestoes WHERE questoes.idquestoes = {$_POST['idenunciado']}");
                        $x = 0;
                        foreach ($dados2 as $dado2) {
                        ?>
                            <label for="resposta<?= $x ?>">Resposta <?= $x + 1 ?></label>
                            <div class="marcar">
                                <input type="radio" name="respostacorreta" value='<?= $dado2['idrespostas'] ?>' title="Marcar como correta" <?php echo $dado2['valor'] == '1' ? "checked" : "" ?>>
                                <input type="hidden" name="idresposta<?= $x ?>" value="<?= $dado2['idrespostas'] ?>">
                                <textarea name="resposta<?= $x ?>" id="resposta<?= $x ?>" cols="40" rows="4"><?= $dado2['resposta'] ?></textarea>
                            </div>
                        <?php
                            $x++;
                        }
                        ?>
                    </div>

                    <input type="submit" name="Editar" value="Editar Questão" class="btn-envia">
                <?php
                }
                ?>
            </form>
        </div>
    </main>
</body>

</html>