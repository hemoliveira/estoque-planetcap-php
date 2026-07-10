<?php
function getIdProduto($codigo) {
    $sql = "SELECT ID FROM PRODUTO WHERE CODIGO = '$codigo'";
    $rec = mysqli_fetch_array(executeQuery($sql));
    return $rec['ID'];
}

function getIdFornecedor($nome) {
    $sql = "SELECT ID FROM FORNECEDOR WHERE NOME = '$nome'";
    $rec = mysqli_fetch_array(executeQuery($sql));
    return $rec['ID'];
}

function getIdCategoria($nome) {
    $sql = "SELECT ID FROM CATEGORIA WHERE NOME = '$nome'";
    $rec = mysqli_fetch_array(executeQuery($sql));
    return $rec['ID'];
}

function getIdLoja($nome) {
    $sql = "SELECT ID FROM LOJA WHERE NOME = '$nome'";
    $rec = mysqli_fetch_array(executeQuery($sql));
    return $rec['ID'];
}

function validaDados() {
    $codigos = $_POST['codigo'] ?? [];
    $quantidades = $_POST['quantidade'] ?? [];
    $erro = '';
    for($i = 0; $i < count($codigos); $i++){
        if(($codigos[$i] ?? '') == '') {
            $erro .= "Código de Produto é obrigatório!<br>";
        } else if(!validaCodigo($codigos[$i])){
            $erro .= "Código de Produto inexistente: $codigos[$i]<br>";
        }
        if(($quantidades[$i] ?? '') == '') {
            $erro .= "Quantidade é obrigatório!<br>";
        }
    }
    if(!empty($erro)) {
        echo "<script type='text/javascript'>";
        echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', '$erro');});";
        echo "</script>";
        return false;
    } else {
        return true;
    }
}

function validaCodigo($codigo) {
    $valido = false;
    $query = "SELECT COUNT(*) FROM PRODUTO WHERE CODIGO = '$codigo'";
    $result = executeQuery($query);
    $rec = mysqli_fetch_array($result);
    if($rec[0] == 1){
        $valido = true;
    }
    return $valido;
}

function getDataSistema() {
    // Pega a data atual
    $data_atual = date("Y-m-d");

    // Pega o ano da variavel $data_atual
    $ano_atual = substr($data_atual,0,4);

    // Pega o mês da variavel $data_atual
    $mes_atual = substr($data_atual,5,2);

    // Pega o dia da variavel $data_atual
    $dia_atual = substr($data_atual,8,2);

    // Concatena as partes da data atual no formato dd-mm-aaaa
    $data_atual = $dia_atual."-".$mes_atual."-".$ano_atual;

    return mktime(0,0,0,$mes_atual,$dia_atual,$ano_atual);
}

function getDiasDiferenca($data) {
    $dataSistema = getDataSistema();

    // Pega o ano da variavel $data_atual
    $ano_atual = substr($data,0,4);

    // Pega o mês da variavel $data_atual
    $mes_atual = substr($data,5,2);

    // Pega o dia da variavel $data_atual
    $dia_atual = substr($data,8,2);

    // Obtém um timestamp Unix para a data do banco onde o 0
    // ( zero ) são respectivamente horas , minutos , segundos
    $data = mktime(0,0,0,$mes_atual,$dia_atual,$ano_atual);

    // Faz o calculo da diferença em dias entre as duas datas
    //24 horas * 60 Min * 60 seg = 86400
    $dias = ($dataSistema - $data)/86400;

    // Pega a parte inteira da variavel $dias
    $dias = ceil($dias);

    return $dias;
}

function adicionaDia($data){
    // Pega o ano da variavel $data_atual
    $ano_atual = substr($data,0,4);

    // Pega o mês da variavel $data_atual
    $mes_atual = substr($data,5,2);

    // Pega o dia da variavel $data_atual
    $dia_atual = substr($data,8,2);

    // Obtém um timestamp Unix para a data do banco onde o 0
    // ( zero ) são respectivamente horas , minutos , segundos
    $novaData = date("Y-m-d", mktime ( 0, 0, 0, $mes_atual, $dia_atual + 1, $ano_atual ));

    return $novaData;
}

function formataData($data) {
    // Pega o ano da variavel $data_atual
    $ano_atual = substr($data,0,4);

    // Pega o mês da variavel $data_atual
    $mes_atual = substr($data,5,2);

    // Pega o dia da variavel $data_atual
    $dia_atual = substr($data,8,2);

    return $dia_atual."/".$mes_atual."/".$ano_atual;
}

$disabled = 'false';
function verificaPermissaoEdicao($data) {
    $perfil = $_COOKIE["perfil"] ?? '';
    if($perfil == 'LOJA' && getDiasDiferenca($data) <= 2) {
        $disabled = 'false';
    }
    else if($perfil == 'SUPERVISOR' && getDiasDiferenca($data) <= 5) {
        $disabled = 'false';
    }
    else if($perfil == 'ADMINISTRADOR') {
        $disabled = 'false';
    } else {
        $disabled = 'true';
    }
    return $disabled;
}
?>