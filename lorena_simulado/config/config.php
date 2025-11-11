<?php

function novaConexao($banco = 'simulado')
{
    $servidor = '127.0.0.1';
    $usuario = 'root';
    $senha = '';

    $conexao = new mysqli($servidor, $usuario, $senha, $banco);

    if ($conexao->connect_error) {
        die($conexao->connect_error);
    }
    return $conexao;
}

function InserirExcluir($sql, $parametros, $array, $banco = 'simulado')
{
    $conexao = novaConexao($banco);
    if ($parametros != null && $array != null) {
        $stmt = $conexao->prepare($sql);

        $stmt->bind_param($parametros, ...$array);
        $stmt->execute();
    } else {
        $conexao->query($sql);
    }

    return $conexao->insert_id;
    $conexao->close();
}

function Consulta($sql, $banco = 'simulado')
{
    $conexao = novaConexao($banco);
    $resultado = $conexao->query($sql);
    $registros = [];

    if (!empty($resultado->num_rows) && $resultado->num_rows > 0) {
        while ($row = $resultado->fetch_assoc()) {
            $registros[] = $row;
        }
    } else {
        echo $conexao->error;
    }

    $conexao->close();
    return $registros;
}
