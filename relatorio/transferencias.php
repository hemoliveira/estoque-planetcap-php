<?php
include('../cabecalho.php');
include('perfil.php');

$postFornecedor = $_POST['FORNECEDOR'] ?? '';
$postLoja = $_POST['LOJA'] ?? '';
$postCategoria = $_POST['CATEGORIA'] ?? '';
$postDataInicial = $_POST['DATA_INICIAL'] ?? '';
$postDataFinal = $_POST['DATA_FINAL'] ?? '';
$postCodigo = $_POST['CODIGO'] ?? '';
$postLojaOrigem = $_POST['LOJA_ORIGEM'] ?? '';
$postLojaDestino = $_POST['LOJA_DESTINO'] ?? '';

$lojaValue = $postLoja;
$lojaAllowBlank = 'true';
include('../include/lojas.php');

$categoriaValue = $postCategoria;
$categoriaAllowBlank = 'true';
include('../include/categorias.php');

$fornecedorValue = $postFornecedor;
$fornecedorAllowBlank = 'true';
include('../include/fornecedores.php');

$loja = $postLoja;

if($postDataInicial == ''){
    $data = date('d-m-Y');
    $dataInicial = substr($data, 6,9)."-".substr($data, 3,2)."-01";
    $dataInicial2 = "01/".substr($data, 3,2)."/".substr($data, 6,9);
} else {
    $dataInicial = $postDataInicial;
    $dataInicial2 = $postDataInicial;
    $dataInicial = substr($dataInicial, 6,9)."-".substr($dataInicial, 3,2)."-".substr($dataInicial, 0,2);
}

if($postDataFinal == ''){
    $data = date('d-m-Y');
    $dataFinal = substr($data, 6,9)."-".substr($data, 3,2)."-31";
    $dataFinal2 = "31/".substr($data, 3,2)."/".substr($data, 6,9);
} else {
    $dataFinal = $postDataFinal;
    $dataFinal2 = $postDataFinal;
    $dataFinal = substr($dataFinal, 6,9)."-".substr($dataFinal, 3,2)."-".substr($dataFinal, 0,2);
}
$sql = "SELECT * FROM
        (SELECT PRODUTO.ID, CODIGO, DESCRICAO, VALOR_CUSTO, VALOR_VENDA, FORNECEDOR.NOME AS FORNECEDOR";

if($loja == '' || $loja == 'QG') {
    $sql .= ",IFNULL((SELECT SUM(QUANTIDADE) FROM TRANSFERENCIA_PRODUTO, TRANSFERENCIA WHERE TRANSFERENCIA.ID = TRANSFERENCIA_PRODUTO.ID_TRANSFERENCIA AND ID_PRODUTO = PRODUTO.ID AND TRANSFERENCIA.ID_LOJA_DESTINO = 5 AND DATA >='$dataInicial' AND DATA <='$dataFinal'),0)
        -IFNULL((SELECT SUM(QUANTIDADE) FROM TRANSFERENCIA_PRODUTO, TRANSFERENCIA WHERE TRANSFERENCIA.ID = TRANSFERENCIA_PRODUTO.ID_TRANSFERENCIA AND ID_PRODUTO = PRODUTO.ID AND TRANSFERENCIA.ID_LOJA_ORIGEM = 5 AND DATA >='$dataInicial' AND DATA <='$dataFinal'),0) AS QG";    
} else {
    $sql .= ", 0 AS QG";
}
if($loja == '' || $loja == 'Beiramar') {
    $sql .= ",IFNULL((SELECT SUM(QUANTIDADE) FROM TRANSFERENCIA_PRODUTO, TRANSFERENCIA WHERE TRANSFERENCIA.ID = TRANSFERENCIA_PRODUTO.ID_TRANSFERENCIA AND ID_PRODUTO = PRODUTO.ID AND TRANSFERENCIA.ID_LOJA_DESTINO = 1 AND DATA >='$dataInicial' AND DATA <='$dataFinal'),0)
        -IFNULL((SELECT SUM(QUANTIDADE) FROM TRANSFERENCIA_PRODUTO, TRANSFERENCIA WHERE TRANSFERENCIA.ID = TRANSFERENCIA_PRODUTO.ID_TRANSFERENCIA AND ID_PRODUTO = PRODUTO.ID AND TRANSFERENCIA.ID_LOJA_ORIGEM = 1 AND DATA >='$dataInicial' AND DATA <='$dataFinal'),0) AS BEIRAMAR";
} else {
    $sql .= ", 0 AS BEIRAMAR";
}
if($loja == '' || $loja == 'Itaguacu') {
    $sql .= ",IFNULL((SELECT SUM(QUANTIDADE) FROM TRANSFERENCIA_PRODUTO, TRANSFERENCIA WHERE TRANSFERENCIA.ID = TRANSFERENCIA_PRODUTO.ID_TRANSFERENCIA AND ID_PRODUTO = PRODUTO.ID AND TRANSFERENCIA.ID_LOJA_DESTINO = 4 AND DATA >='$dataInicial' AND DATA <='$dataFinal'),0)
        -IFNULL((SELECT SUM(QUANTIDADE) FROM TRANSFERENCIA_PRODUTO, TRANSFERENCIA WHERE TRANSFERENCIA.ID = TRANSFERENCIA_PRODUTO.ID_TRANSFERENCIA AND ID_PRODUTO = PRODUTO.ID AND TRANSFERENCIA.ID_LOJA_ORIGEM = 4 AND DATA >='$dataInicial' AND DATA <='$dataFinal'),0) AS ITAGUACU";
} else {
    $sql .= ", 0 AS ITAGUACU";
}
if($loja == '' || $loja == 'Mueller') {
    $sql .= ",IFNULL((SELECT SUM(QUANTIDADE) FROM TRANSFERENCIA_PRODUTO, TRANSFERENCIA WHERE TRANSFERENCIA.ID = TRANSFERENCIA_PRODUTO.ID_TRANSFERENCIA AND ID_PRODUTO = PRODUTO.ID AND TRANSFERENCIA.ID_LOJA_DESTINO = 3 AND DATA >='$dataInicial' AND DATA <='$dataFinal'),0)
        -IFNULL((SELECT SUM(QUANTIDADE) FROM TRANSFERENCIA_PRODUTO, TRANSFERENCIA WHERE TRANSFERENCIA.ID = TRANSFERENCIA_PRODUTO.ID_TRANSFERENCIA AND ID_PRODUTO = PRODUTO.ID AND TRANSFERENCIA.ID_LOJA_ORIGEM = 3 AND DATA >='$dataInicial' AND DATA <='$dataFinal'),0) AS MUELLER";
} else {
    $sql .= ", 0 AS MUELLER";
}
if($loja == '' || $loja == 'Mueller') {
    $sql .= ",IFNULL((SELECT SUM(QUANTIDADE) FROM TRANSFERENCIA_PRODUTO, TRANSFERENCIA WHERE TRANSFERENCIA.ID = TRANSFERENCIA_PRODUTO.ID_TRANSFERENCIA AND ID_PRODUTO = PRODUTO.ID AND TRANSFERENCIA.ID_LOJA_DESTINO = 6 AND DATA >='$dataInicial' AND DATA <='$dataFinal'),0)
        -IFNULL((SELECT SUM(QUANTIDADE) FROM TRANSFERENCIA_PRODUTO, TRANSFERENCIA WHERE TRANSFERENCIA.ID = TRANSFERENCIA_PRODUTO.ID_TRANSFERENCIA AND ID_PRODUTO = PRODUTO.ID AND TRANSFERENCIA.ID_LOJA_ORIGEM = 6 AND DATA >='$dataInicial' AND DATA <='$dataFinal'),0) AS MUELLER_DEPOSITO";
} else {
    $sql .= ", 0 AS MUELLER_DEPOSITO";
}
$sql .= " FROM PRODUTO, FORNECEDOR, CATEGORIA
        WHERE PRODUTO.ID_FORNECEDOR = FORNECEDOR.ID
        AND PRODUTO.ID_CATEGORIA = CATEGORIA.ID";
if($postCodigo != '') {
    $sql .= " AND PRODUTO.CODIGO = '{$postCodigo}'";
}
if($postFornecedor != '') {
    $sql .= " AND FORNECEDOR.NOME = '{$postFornecedor}'";
}
if($postCategoria != '') {
    $sql .= " AND CATEGORIA.NOME = '{$postCategoria}'";
}

$sql .= " ORDER BY FORNECEDOR.ORDEM, PRODUTO.CODIGO
        ) AS RESULTADO
        WHERE RESULTADO.QG != 0 OR RESULTADO.BEIRAMAR != 0 OR RESULTADO.ITAGUACU != 0 OR RESULTADO.MUELLER != 0 OR RESULTADO.MUELLER_DEPOSITO != 0";
$result = executeQuery($sql);
$nbrows = mysqli_num_rows($result);
?>

<html>
    <head>
        <title>Transferências</title>
        <script type="text/javascript">
        <?php 
            echo "var dataInicial = '". $postDataInicial."';\n";
            echo "var dataFinal = '". $postDataFinal."';\n";
            echo "var lojaOrigem = '". $postLojaOrigem."';\n";
            echo "var lojaDestino = '". $postLojaDestino."';\n";
            echo "var codigo = '". $postCodigo."';\n";
        ?>
        Ext.onReady(function(){

            var simple = new Ext.FormPanel({
                labelWidth: 75,
                url:'list.php',
                frame:true,
                title: 'Filtro',
                bodyStyle:'padding:5px 5px 0',
                width: 350,
                defaults: {
                    width: 230
                },
                defaultType: 'textfield',
                standardSubmit: true,

                items: [{
                    inputType: 'hidden',
                    id: 'submitted',
                    name: 'submitted',
                    value: '1'
                },{
                    fieldLabel: 'Código',
                    name: 'CODIGO',
                    value: codigo
                },
                    new Ext.form.DateField({
                        fieldLabel: 'Data Inicial',
                        name: 'DATA_INICIAL',
                        value: dataInicial
                }), 
                    new Ext.form.DateField({
                    fieldLabel: 'Data Final',
                    name: 'DATA_FINAL',
                    value: dataFinal
                }),
                    comboLojas, comboCategorias, comboFornecedores
                ],
                buttons: [{
                    text: 'Buscar',
                    handler: function() {
                        simple.getForm().getEl().dom.action = 'transferencias.php';
                        simple.getForm().getEl().dom.method = 'POST';
                        simple.getForm().submit();
                    }
                },{
                    text: 'Cancelar',
                    handler: function() {
                        document.location.href = '../index.php';
                    }
                }]
            });
            simple.render('filtro');
        });
        </script>
    </head>
    <body>
        <div id="filtro" style="padding: 20px"></div>
        <div id="estoque" style="padding-left: 20px; padding-bottom: 20px">
        <span style='font-family: verdana; font-size: 11px; font-weight: bold'>
            Relatório de Transferências de <?php echo "$dataInicial2 até $dataFinal2"?><br><br>
        <table border="1" style="font-family: verdana; font-size: 11px">
        <table border="1" cellpadding="0" cellspacing="0" style="font-family: verdana; font-size: 11px">
            <tr style="font-weight: bold; background-color: rgb(192,192,192);">
                <td style="width: 100px;text-align: center;">Código</td>
                <td style="width: 350px">Descrição</td>
                <td style="width: 80px; text-align: center;">Custo</td>
                <td style="width: 80px; text-align: center;">Venda</td>
                <td style="width: 80px; text-align: center;">QG</td>
                <td style="width: 80px; text-align: center;">Beiramar</td>
                <td style="width: 80px; text-align: center;">Itaguaçu</td>
                <td style="width: 80px; text-align: center;">Mueller</td>
                <td style="width: 80px; text-align: center;">Mueller Depósito</td>
            </tr>
        <?php
            $totalGeral = array(0,0,0,0,0);
            $custoGeral = array(0,0,0,0,0);
            $fornecedor = null;
            while($rec = mysqli_fetch_array($result)){
                $total = $rec['QG'] + $rec['BEIRAMAR'] + $rec['ITAGUACU'] + $rec['MUELLER'] + $rec['MUELLER_DEPOSITO'];
                $custo = $total * $rec['VALOR_CUSTO'];
                $fornecedorNovo = $rec['FORNECEDOR'];
                if($fornecedor != $fornecedorNovo) {
                    echo "</tr><tr><td style='text-align: center; background-color: rgb(192,192,192); font-weight: bold;' colspan=9>$fornecedorNovo</td></tr>";
                    $fornecedor = $fornecedorNovo;    
                }
                echo "<tr>
                		<td style='text-align: center;'>{$rec['CODIGO']}</td>
                		<td nowrap>{$rec['DESCRICAO']}</td>
                		<td style='text-align: center;'>".number_format($rec['VALOR_CUSTO'], 2, ',', '.')."</td>
                		<td style='text-align: center;'>".number_format($rec['VALOR_VENDA'], 2, ',', '.')."</td>
                		<td style='text-align: center;'>".(($rec['QG']==0)?"&nbsp;":$rec['QG'])."</td>
                		<td style='text-align: center;'>".(($rec['BEIRAMAR']==0)?"&nbsp;":$rec['BEIRAMAR'])."</td>
                		<td style='text-align: center;'>".(($rec['ITAGUACU']==0)?"&nbsp;":$rec['ITAGUACU'])."</td>
                		<td style='text-align: center;'>".(($rec['MUELLER']==0)?"&nbsp;":$rec['MUELLER'])."</td>
                		<td style='text-align: center;'>".(($rec['MUELLER_DEPOSITO']==0)?"&nbsp;":$rec['MUELLER_DEPOSITO'])."</td>
                		</tr>";
                $totalGeral[0] += $rec['QG'];
                $totalGeral[1] += $rec['BEIRAMAR'];
                $totalGeral[2] += $rec['ITAGUACU'];
                $totalGeral[3] += $rec['MUELLER'];
                $totalGeral[4] += $rec['MUELLER_DEPOSITO'];
                $custoGeral[0] += $rec['VALOR_CUSTO']* $rec['QG'];
                $custoGeral[1] += $rec['VALOR_CUSTO']* $rec['BEIRAMAR'];
                $custoGeral[2] += $rec['VALOR_CUSTO']* $rec['ITAGUACU'];
                $custoGeral[3] += $rec['VALOR_CUSTO']* $rec['MUELLER'];
                $custoGeral[4] += $rec['VALOR_CUSTO']* $rec['MUELLER_DEPOSITO'];
            }
        ?>
        <tr style="font-weight: bold; background-color: rgb(192,192,192);">
            <td style="width: 350px" colspan="4">TOTAL</td>
            <td style="width: 80px; text-align: center;"><?php echo $totalGeral[0] ?></td>
            <td style="width: 80px; text-align: center;"><?php echo $totalGeral[1] ?></td>
            <td style="width: 80px; text-align: center;"><?php echo $totalGeral[2] ?></td>
            <td style="width: 80px; text-align: center;"><?php echo $totalGeral[3] ?></td>
            <td style="width: 80px; text-align: center;"><?php echo $totalGeral[4] ?></td>
        </tr>
        <?php 
            if($perfil == 'ADMINISTRADOR') {
        ?>
        <tr style="font-weight: bold; background-color: rgb(192,192,192);">
            <td style="width: 350px" colspan="4">CUSTO TOTAL</td>
            <td style="width: 80px; text-align: center;"><?php echo number_format($custoGeral[0], 2, ',', '.') ?></td>
            <td style="width: 80px; text-align: center;"><?php echo number_format($custoGeral[1], 2, ',', '.') ?></td>
            <td style="width: 80px; text-align: center;"><?php echo number_format($custoGeral[2], 2, ',', '.') ?></td>
            <td style="width: 80px; text-align: center;"><?php echo number_format($custoGeral[3], 2, ',', '.') ?></td>
            <td style="width: 80px; text-align: center;"><?php echo number_format($custoGeral[4], 2, ',', '.') ?></td>
        </tr>
        <?php 
            }
        ?>
    </table>
    </div>        
    </body>
</html>
