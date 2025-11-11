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

    <style>
        .centered {
            flex-direction: column;
        }
    </style>
</head>

<body>
    <?php include_once "./nav.php" ?>

    <main class="centered mt">
        <?php
        if (isset($_POST['responder'])) {
            $dados1 = Consulta("SELECT * FROM questionario WHERE idquestionario = {$_POST['questionario']}");
            foreach ($dados1 as $dado1) { ?>
                <h1><?= $dado1['titulo'] ?></h1>
                <div id="notionquestion">
                    <?php
                    for ($i = 1; $i <= $dado1['numerodequestoes']; $i++) {
                    ?>
                        <div class="notionquestion">
                            <button><?= $i ?></button>
                        </div>
                    <?php
                    }
                    ?>
                </div>
                <br>
                <div class="card card-questoes-responder">
                    <form action="./responder.php" method="post">
                        <input type="hidden" name="questionario" value="<?= $dado1['idquestionario'] ?>">

                        <ol id="questoes" class="questoes-responder">
                            <?php
                            $dados2 = Consulta("SELECT * FROM questionario
                        INNER JOIN questionario_has_questoes ON questionario_has_questoes.idquestionario = questionario.idquestionario
                        INNER JOIN questoes ON questoes.idquestoes = questionario_has_questoes.idquestoes
                        WHERE questionario.idquestionario = {$dado1['idquestionario']}");

                            $x = 1;
                            foreach ($dados2 as $dado2) {
                            ?>
                                <li class="sem-style">
                                    <h3><?= $dado2['titulo'] ?></h3>

                                    <input type="hidden" name="questao<?= $x ?>" value="<?= $dado2['idquestoes'] ?>">
                                    <ol class="respostas">
                                        <?php
                                        $dados3 = Consulta("SELECT * FROM respostas
                                    INNER JOIN questoes ON questoes.idquestoes = respostas.Questoes_idquestoes
                                    WHERE questoes.idquestoes = {$dado2['idquestoes']}");

                                        foreach ($dados3 as $dado3) {
                                        ?>
                                            <li>
                                                <div class="resposta">
                                                    <input type="radio" name="resposta<?= $x ?>" onchange="confereresposta()" value="<?= $dado3['idrespostas'] ?>" id="questao<?= $dado3['idrespostas'] ?>">
                                                    <label for="questao<?= $dado3['idrespostas'] ?>"><?= $dado3['resposta'] ?></label>
                                                </div>
                                            </li>
                                        <?php
                                        }
                                        ?>
                                    </ol>
                                </li>
                            <?php
                                $x++;
                            }
                            ?>

                        </ol>
                        <input type="submit" name="pontuacao" value="Conferir pontuação" class="btn-envia">
                    </form>
                </div>
            <?php
            }
        }

        if (isset($_POST['pontuacao'])) {
            $dados1 = Consulta("SELECT * FROM questionario WHERE idquestionario = {$_POST['questionario']}"); ?>

            <div class="card">
                <?php foreach ($dados1 as $dado1) { ?>
                    <?php

                    $con = Consulta("SELECT * FROM questionario
                    INNER JOIN questionario_has_questoes ON questionario_has_questoes.idquestionario = questionario.idquestionario
                    INNER JOIN questoes ON questoes.idquestoes = questionario_has_questoes.idquestoes
                    INNER JOIN respostas ON questoes.idquestoes = respostas.Questoes_idquestoes
                    WHERE questionario.idquestionario = {$_POST['questionario']};");
                    $x = 1;
                    $pontos = 0;

                    foreach ($con as $pontuacao) {
                        if ($pontuacao['valor'] == 1) {
                            if ($pontuacao['idquestoes'] == $_POST['questao' . $x]) {
                                if (isset($_POST['resposta' . $x])) {
                                    if ($pontuacao['idrespostas'] == $_POST['resposta' . $x]) {
                                        $pontos++;
                                    }
                                }
                            }
                            $x++;
                        }
                    }
                    ?>

                    <h1>
                        <?php if ($dado1['numerodequestoes'] != 0) {
                            echo $dado1['titulo'] . ' - ' . number_format(($pontos / $dado1['numerodequestoes']) * 100, 2) . "%";
                        } else {
                            echo "Não há questões cadastradas neste formulário";
                        } ?>
                    </h1>

                    <p>Você acertou <?= $pontos ?> questões de um total de <?= $dado1['numerodequestoes'] ?></p>

                    <br>

                    <ol id="questoes" class="card-questoes sem-style">
                        <?php

                        $dados2 = Consulta("SELECT * FROM questionario
                        INNER JOIN questionario_has_questoes ON questionario_has_questoes.idquestionario = questionario.idquestionario
                        INNER JOIN questoes ON questoes.idquestoes = questionario_has_questoes.idquestoes
                        WHERE questionario.idquestionario = {$dado1['idquestionario']}");
                        $x = 1;
                        foreach ($dados2 as $dado2) { ?>
                            <li class="card">
                                <input type="hidden" name="questao<?= $x ?>" value="<?= $dado2['idquestoes'] ?>">

                                <h3><?= $dado2['questao'] ?></h3>

                                <ol class="respostas">
                                    <?php

                                    $dados3 = Consulta("SELECT * FROM respostas
                                    INNER JOIN questoes ON questoes.idquestoes = respostas.Questoes_idquestoes
                                    WHERE questoes.idquestoes = {$dado2['idquestoes']}");

                                    $respostacorreta = isset($_POST['resposta' . $x]) ? Consulta("SELECT idrespostas, valor FROM respostas WHERE idrespostas = {$_POST['resposta' .$x]}") : [['valor' => '0']];
                                    $respostacorreta = $respostacorreta[0]['valor'] == 1 ? $respostacorreta[0]['idrespostas'] : false;

                                    foreach ($dados3 as $dado3) {
                                        if ($respostacorreta == $dado3['idrespostas']) { ?>
                                            <li style='color: green'>
                                                <label for="questao<?= $dado3['idrespostas'] ?>">
                                                    <?= $dado3['resposta'] ?>
                                                </label>
                                            </li>
                                        <?php } else {  ?>
                                            <li>
                                                <label for="questao<?= $dado3['idrespostas'] ?>">
                                                    <?= $dado3['resposta'] ?>
                                                </label>
                                            </li>
                                    <?php
                                        }
                                    }
                                    ?>
                                </ol>
                            </li>
                        <?php
                            $x++;
                        }
                        ?>
                    </ol>

                    <br>
                    <form action="meus_questionarios.php" method="post">
                        <input type="hidden" name="idquestionario" value="<?= $dado1['idquestionario'] ?>">
                        <input type="hidden" name="pontuacao" value="<?= $pontos ?>">
                        <input type="submit" value="Salvar resposta" class="btn-envia">
                    </form>

                    <br>
                    <button onclick="history.go(-1)" class="center">Voltar e tentar mais uma vez</button>
                    <br>
            </div>
    <?php            }
            }        ?>
    </main>

    <script>
        function confereresposta() {
            cards = document.querySelectorAll("#notionquestion > *");
            ele = cards[0].firstElementChild;
            questoes = document.querySelectorAll('#questoes > *');
            for (j = 0; j < cards.length; j++) {
                for (i = 0; i < questoes[cards[j].firstElementChild.textContent - 1].lastElementChild.children.length; i++) {
                    if (questoes[cards[j].firstElementChild.textContent - 1].lastElementChild.children[i].firstElementChild.checked) {
                        cards[j].firstElementChild.style.backgroundColor = 'green';
                        i = questoes[cards[j].firstElementChild.textContent - 1].lastElementChild.children.length + 1;
                    } else {
                        cards[j].firstElementChild.style.backgroundColor = 'red';
                    }

                }

            }
        }
    </script>
</body>

</html>