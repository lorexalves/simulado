<div class="header-principal">
    <nav>
        <?php if (isset($_COOKIE['tipo'])) { ?>
            <?php if ($_COOKIE['tipo'] == 2) { ?>

                <a href="./materia.php">Matérias</a>
                <a href="./topicos.php">Tópicos</a>
                <a href="./questoes.php">Questões</a>
                <a href="./criar_questionario.php">Criar Questionário</a>

            <?php } else { ?>

                <a href="./questionarios.php">Questionários</a>
                <a href="./meus_questionarios.php">Meus Questionários</a>

            <?php } ?>

            <a href="./contato.php">Contato</a>

        <?php } else { ?>

            <a href="../index.php">Login</a>

        <?php } ?>
    </nav>
</div>