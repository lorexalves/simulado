<?php

include_once "../config/gerenciar_uso.php";
include_once '../config/config.php';

if (isset($_POST['Criar'])) {
    $enunciado = isset($_POST['enunciado']) ? $_POST['enunciado'] : '';
    $numeroquestoes = isset($_POST['numeroquestoes']) ? $_POST['numeroquestoes'] : '';
    $topicos = isset($_POST['topicos']) ? $_POST['topicos'] : '';
    if (Consulta("SELECT COUNT(*) FROM questoes WHERE questao = '$enunciado'")[0]['COUNT(*)'] == 0) {
        InserirExcluir("INSERT INTO questoes VALUES (?, ?, ?)", 'sss', ['', $enunciado, $topicos]);
        $id = Consulta("SELECT idquestoes FROM questoes WHERE questao = '$enunciado'")[0]['idquestoes'];

        $respostas = [];
        for ($i = 0; $i < $numeroquestoes; $i++) {
            if (isset($_POST['resposta' . $i])) {
                $respostas[] = $_POST['resposta' . $i];
                $valor = $_POST['respostacorreta'] == 'resposta' . $i ? 1 : 0;
                InserirExcluir("INSERT INTO respostas VALUES(?,?,?,?)", "isii", ['', $_POST['resposta' . $i], $id, $valor]);
            }
        }
        $valor = 'Questão criada com sucesso';
    } else {
        $valor = 'Enunciado existente';
    }
}

if (isset($_POST['Excluir'])) {
    $enunciado = isset($_POST['enunciado']) ? $_POST['enunciado'] : '';

    if (Consulta("SELECT COUNT(*) FROM questoes WHERE questao = '$enunciado'")[0]['COUNT(*)'] > 0) {
        $id = Consulta("SELECT * FROM questoes WHERE questao = '$enunciado'")[0]['idquestoes'];
        InserirExcluir("DELETE FROM respostas WHERE Questoes_idQuestoes = ?", 'i', [$id]);
        InserirExcluir("DELETE FROM questionario_has_questoes WHERE idquestoes = ?", 'i', [$id]);
        InserirExcluir("DELETE FROM questoes WHERE questao = ?", 's', [$enunciado]);
        $valor = 'Questão excluida com sucesso';
    } else {
        $valor = 'Enunciado não existente';
    }
}

$topicos = Consulta("SELECT * FROM topicos");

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
        <div class="card-container">
            <?php if (!isset($_POST['Consultar'])) { ?>
                <div class="card">
                    <form action="./questoes.php" method="post">
                        <h2 class="titulo-principal">Questões</h2>

                        <?php if (isset($valor)) : ?>
                            <div class="alerta">
                                <?= $valor ?>
                            </div>
                        <?php endif; ?>

                        <div class="grupo-input">
                            <label for="enunciado">Enunciado:</label>
                            <textarea name="enunciado" id="enunciado" rows="3" required></textarea>
                        </div>

                        <div class="grupo-input">
                            <label for="topicos">Topico:</label>
                            <select name="topicos" id="topicos" required>
                                <?php foreach ($topicos as $topico) { ?>
                                    <option value="<?= $topico['idTopicos'] ?>"><?= $topico['topico'] ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="grupo-input">
                            <label for="numeroquestoes">Número de respostas:</label>
                            <input type="number" name="numeroquestoes" id="numeroquestoes" min='2' value='2'>
                        </div>

                        <button type="button" onclick="gerarrespostas()">Gerar respostas</button>

                        <div id="respostas"> </div>

                        <input type="submit" name="Criar" value="Criar" class="btn-envia">
                    </form>

                    <form action="#" method="post">
                        <input type="submit" name="Consultar" value="Consultar" class="btn-envia">
                    </form>
                </div>
                <?php } else {
                $enunciado = isset($_POST['enunciado']) ? $_POST['enunciado'] : '';
                $numeroquestoes = isset($_POST['numeroquestoes']) ? $_POST['numeroquestoes'] : '';
                $dados = (Consulta("SELECT * FROM questoes WHERE questao LIKE '%$enunciado%'"));

                $x = 0;
                foreach ($dados as $dado) { ?>
                    <div class="card">
                        <h3><?= $dado['questao']; ?></h3>

                        <ol class="respostas">
                            <?php
                            $respostas = Consulta("SELECT * FROM questoes INNER JOIN respostas ON respostas.Questoes_idQuestoes = questoes.idQuestoes WHERE Questoes_idQuestoes = {$dado['idquestoes']} ORDER BY questao;");

                            foreach ($respostas as $resposta) { ?>
                                <li><?= $resposta['resposta'] ?></li>
                            <?php } ?>
                        </ol>

                        <form action="./editar_questoes.php" method="post">
                            <input type="hidden" name="idenunciado" value='<?= $dado['idquestoes']; ?>'>
                            <input type="submit" name="Editar" value="Editar" class="btn-envia">
                        </form>

                        <form action="./questoes.php" method="post">
                            <input type="hidden" name="enunciado" value='<?= $dado["questao"]; ?>'>
                            <input type="submit" name="Excluir" value="Excluir" class="btn-envia">
                        </form>
                    </div>
            <?php $x++;
                }
            }
            ?>
        </div>
    </main>

    <script>
        function gerarrespostas() {
            numero = document.getElementById('numeroquestoes');
            respostas = document.getElementById('respostas');
            respostas.innerHTML = '';

            for (i = 0; i < numero.value; i++) {
                p = document.createElement('label');
                p.setAttribute('for', 'resposta' + i);
                p.innerHTML = 'Resposta ' + (i + 1);
                respostas.appendChild(p);

                div = document.createElement('div');
                div.setAttribute('class', 'marcar');

                radio = document.createElement('input');
                radio.setAttribute('type', 'radio')
                radio.setAttribute('name', 'respostacorreta')
                radio.setAttribute('value', 'resposta' + i)
                radio.setAttribute('title', 'Marcar como correta')
                radio.setAttribute('checked', 'checked')
                div.appendChild(radio);

                resposta = document.createElement('textarea');
                resposta.setAttribute('name', 'resposta' + i);
                resposta.setAttribute('id', 'resposta' + i);
                resposta.setAttribute('cols', '40');
                resposta.setAttribute('rows', '4');
                div.appendChild(resposta);
                respostas.appendChild(div);
            }

        }
    </script>
</body>

</html>