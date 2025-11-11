<?php

include_once "../config/gerenciar_uso.php";
include_once '../config/config.php';

if (isset($_POST['Excluir'])) {
    $questionarioTitulo = $_POST['questionario'];
    $count = Consulta("SELECT COUNT(*) FROM questionario WHERE titulo = '{$questionarioTitulo}'")[0]['COUNT(*)'];

    if ($count > 0) {
        $id = Consulta("SELECT idquestionario FROM questionario WHERE titulo = '{$questionarioTitulo}'");
        InserirExcluir("DELETE FROM questionario_has_questoes WHERE idquestionario = ?", "s", [$id]);
        InserirExcluir("DELETE FROM questionario WHERE idquestionario = ?", "s", [$id]);
        echo "Questionário excluído com sucesso";
    } else {
        echo "Questionário não encontrado";
    }
}

if (isset($_POST['Criar'])) {
    $nome = $_POST['questionario'];

    // if (Consulta("SELECT COUNT(*) FROM questionario WHERE titulo = '{$nome}'")[0]['COUNT(*)'] < 1) {
    // Criando novo questionário
    $id = InserirExcluir("INSERT INTO questionario VALUES(?,?,?,?)", 'issi', ['', $nome, $_POST['descricao'], $_POST['numerodequestoes']]);
    for ($i = Consulta("SELECT MIN(idquestoes) FROM questoes")[0]['MIN(idquestoes)']; $i <= Consulta("SELECT MAX(idquestoes) FROM questoes")[0]['MAX(idquestoes)']; $i++) {
        $questaoKey = 'Questao' . $i;

        if (isset($_POST[$questaoKey]) && $_POST[$questaoKey] == $i) {
            InserirExcluir("INSERT INTO questionario_has_questoes VALUES(?, ?, ?)", "iii", ["", $id, $i]);
        }
    }

    $valor = 'Questionário cadastrado';
    // } else {
    //     $valor = 'Nome já cadastrado';
    // }
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Criar Questionario</title>
    <link href="style.css" rel="stylesheet" />
</head>

<body>
    <?php include_once "./nav.php" ?>

    <main class="centered mt">
        <div class="card-container">
            <div class="card">
                <form method="post" action="#" id="addform">
                    <h2 class="titulo-principal">Questionário</h2>

                    <?php if (isset($valor)) : ?>
                        <div class="alerta">
                            <?= $valor ?>
                        </div>
                    <?php endif; ?>

                    <div class="grupo-input">
                        <label for="nome">Nome:</label>
                        <input type="text" name="questionario" id="nome" required>
                    </div>
                    <div class="grupo-input">
                        <label for="descricao">Descrição:</label>
                        <textarea name="descricao" id="descricao" rows="3" required></textarea>
                    </div>

                    <input type="submit" name="Criar" value="Criar" class="btn-envia">
                    <input type="submit" name="Excluir" value="Excluir" class="btn-envia">
                    <input type="submit" name="Consultar" value="Consultar" class="btn-envia">

                    <p>Numero de questões no questionario: <span id="numerodequestoes">0</span></p>
                    <input type="hidden" name="numerodequestoes" id="numerodequestoes2" value='0'>
                </form>
            </div>

            <div class="card">
                <h2 class="titulo-principal">Questões</h2>

                <div class="card-questoes">
                    <?php
                    $dados = Consulta("SELECT * FROM questoes");
                    $x = 1;

                    foreach ($dados as $dado) { ?>
                        <div>
                            <input type="checkbox" onclick="somar(this)" name="Questao<?= $x; ?>" id="Questao<?= $dado['idquestoes']; ?>" value='<?= $dado['idquestoes']; ?>' form="addform">
                            <label for="Questao<?= $dado['idquestoes']; ?>">
                                <?= $dado['questao']; ?>
                                <ol class="respostas">
                                    <?php

                                    $respostas = Consulta("SELECT * FROM questoes
                            INNER JOIN respostas ON respostas.questoes_idquestoes = questoes.idquestoes
                            WHERE questoes_idquestoes = {$dado['idquestoes']}
                            ORDER BY questao;");
                                    foreach ($respostas as $resposta) { ?>
                                        <li><?= $resposta['resposta'] ?></li>
                                    <?php } ?>
                                </ol>
                            </label>
                        </div>
                    <?php $x++;
                    } ?>
                </div>
            </div>
        </div>
    </main>

    <script>
        function somar(elemento) {
            numero = document.getElementById('numerodequestoes');
            numero2 = document.getElementById('numerodequestoes2');

            if (elemento.checked) {
                numero2.value = parseInt(numero.textContent) + 1;
                numero.textContent = parseInt(numero.textContent) + 1;
            } else {
                numero2.value = parseInt(numero.textContent) - 1;
                numero.textContent = parseInt(numero.textContent) - 1;
            }

        }
    </script>
</body>

</html>