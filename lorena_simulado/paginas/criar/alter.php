<?php
    $operacao = $_POST['operacao'];
    $conexao = mysqli_connect('localhost','root','','simulado');
    if($operacao=='incluir'){
        if((!empty($_POST['resposta1'])) &&(!empty($_POST['resposta2'])) && (!empty($_POST['resposta3'])) && (!empty($_POST['resposta4']))){
            $resposta1 = $_POST['resposta1'];
            $resposta2 = $_POST['resposta2'];
            $resposta3 = $_POST['resposta3'];
            $resposta4 = $_POST['resposta4'];
           




            $sql = "INSERT INTO resposta VALUES('','$resposta1', '$resposta2', '$resposta3', '$resposta4');";
            if(mysqli_query($conexao,$sql)){
            echo '<p class="text-center">Cliente cadastrado!</p>';
            echo '<p class="text-center"><a href="questoes.html"> Voltar</a></p>';
           
            }
            else{
                echo '<p>Erro ao cadastrar no Banco de Dados.</p>';
                echo '<p class="text-center"><a href="questoes.html"> Voltar</a></p>';
            }
        }
        else{
            echo '<p class="text-center">Cadastro não efetuado.<br/>Favor preencher todos os campos.</p>';
            echo '<p class="text-center"><a href="questoes.html"> Voltar</a></p>';
        }
    }
?>
