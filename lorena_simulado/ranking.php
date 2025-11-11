<?php include_once "./config/gerenciar_uso.php" ?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notas</title>
    <link rel="stylesheet" href="estilo.css">

</head>

<body>
    <?php include_once "./nav.php" ?>
</body>
<?php
$operacao = $_POST['operacao'] ?? "";
$conexao = mysqli_connect('localhost', 'root', '', 'olimpiada');
if ($operacao == 'incluir') {
    if ((!empty($_POST['pontuacao'])) && (!empty($_POST['porcentagem']))
        && (!empty($_POST['Topicos_idTopicos']))
    ) {
        $pontuacao = $_POST['pontuacao'];
        $porcentagem = $_POST['porcentagem'];
        $topico_IdTopicos = $_POST['topico_idTopicos'];

        $sql = "INSERT INTO notas VALUES('','$pontuacao','$porcentagem','topicos_idTopicos');";
        if (mysqli_query($conexao, $sql)) {

            $sql = "SELECT * FROM serie";
            $selecao = mysqli_query($conexao, $sql);

            $quantidadeSelecionada = mysqli_num_rows($selecao);
            echo '<h1 class="text-center">Pontuação</h1>';
            echo '<table class="table table-striped">';
            echo "<thead><tr><th>ID</th><th>pontuacao</th><th>porcentagem</th><th>Questoes_idQuestoes</th><th>Questoes_topicos_idTopicos</th>";
            echo '<tbody>';
        }
    }
}
?>
<form method="post">
    <input type="hidden" name="operacao" value="incluir">
    <label>
        <div>
            <select name="topicos" id="topicos">
                <?php
                include_once './config.php';
                $topicos = Consulta("SELECT * FROM topicos");
                foreach ($topicos as $topico) { ?>
                    <option value="<?= $topico['idTopicos'] ?>"><?= $topico['topico'] ?></option>
                <?php } ?>
            </select>
        </div>
        <div>
            <label for="pontuação">Pontuação:</label>

        </div>

    </label>
</form>

</html>