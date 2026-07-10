<?php
include('../cabecalho.php');
$postCodigo = $postCodigo ?? '';
$postDescricao = $postDescricao ?? '';
$postCategoria = $postCategoria ?? '';
$postFornecedor = $postFornecedor ?? '';
$postAtivo = $postAtivo ?? '';
$postPeriodo = $postPeriodo ?? '';


$categoriaValue = $postCategoria;
$categoriaAllowBlank = 'true';
include('../include/categorias.php');

$fornecedorValue = $postFornecedor;
$fornecedorAllowBlank = 'true';
include('../include/fornecedores.php');

$ativoValue = $postAtivo;
$ativoAllowBlank = 'true';
include('../include/ativo.php');

$periodo = 3;
if($postPeriodo != '') {
    $periodo = substr($postPeriodo, 0, 2);
}

$data = date("Ymd");
$ano = substr ( $data, 0, 4 );
$mes = substr ( $data, 4, 2 );
$dia = substr ( $data, 6, 2 );
$dataInicial = date("Y-m-d", mktime ( 0, 0, 0, $mes - $periodo, $dia, $ano ));
$dataAtual = date("Y-m-d", mktime ( 0, 0, 0, $mes, $dia, $ano ));

if(isset($_POST['submitted'])) {
    $sql ="SELECT DISTINCT CODIGO, DESCRICAO, VALOR_CUSTO, VALOR_VENDA, FORNECEDOR.NOME AS FORNECEDOR, 
           (SELECT QUANTIDADE FROM ESTOQUE WHERE ID_PRODUTO = PRODUTO.ID AND ID_LOJA = 5) AS QG,
           (SELECT QUANTIDADE FROM ESTOQUE WHERE ID_PRODUTO = PRODUTO.ID AND ID_LOJA = 1) AS BEIRAMAR,
           (SELECT QUANTIDADE FROM ESTOQUE WHERE ID_PRODUTO = PRODUTO.ID AND ID_LOJA = 4) AS ITAGUACU,
           (SELECT QUANTIDADE FROM ESTOQUE WHERE ID_PRODUTO = PRODUTO.ID AND ID_LOJA = 3) AS MUELLER,
           (SELECT QUANTIDADE FROM ESTOQUE WHERE ID_PRODUTO = PRODUTO.ID AND ID_LOJA = 6) AS MUELLER_DEPOSITO,
           (SELECT SUM(QUANTIDADE) FROM MOVIMENTO_PRODUTO, MOVIMENTO WHERE MOVIMENTO.ID = MOVIMENTO_PRODUTO.ID_MOVIMENTO AND ID_PRODUTO = PRODUTO.ID AND MOVIMENTO.DATA >= '{$dataInicial}' AND MOVIMENTO.DATA <= '{$dataAtual}') AS VENDAS_PERIODO
           FROM FORNECEDOR, CATEGORIA, PRODUTO
           WHERE PRODUTO.ID_FORNECEDOR = FORNECEDOR.ID";
    $sql .= " AND CATEGORIA.ID = PRODUTO.ID_CATEGORIA";
    $sql .= " AND CATEGORIA.NOME LIKE '%{$postCategoria}%'";
    $sql .= " AND FORNECEDOR.NOME LIKE '%{$postFornecedor}%'";
    $sql .= " AND PRODUTO.DESCRICAO LIKE '%{$postDescricao}%'";
    $sql .= " AND PRODUTO.CODIGO LIKE '%{$postCodigo}%'";
    if($postAtivo != '') {
        $ATIVO = $postAtivo == 'Sim' ? true : false;
        if($ATIVO) {
            $sql .= " AND PRODUTO.ATIVO = 1";
        } else {
            $sql .= " AND PRODUTO.ATIVO = 0";
        }
    } else {
        $sql .= " AND PRODUTO.ATIVO = 1";
    }
    $sql .= " ORDER BY FORNECEDOR.ORDEM, PRODUTO.CODIGO";
    $result = executeQuery($sql);
    $nbrows = mysqli_num_rows($result);
}
?>
<html>
    <head>
        <title>Relatório de Estoque Geral</title>
        <script type="text/javascript">
        <?php 
            echo "var CODIGO  = '". $postCodigo."';\n";
            echo "var DESCRICAO  = '". $postDescricao."';\n";
            if($postPeriodo != ''){
                echo "var PERIODO  = '". $postPeriodo."';\n";
            } else {
                echo "var PERIODO  = '3 meses';\n";
            }
        ?>
        Ext.onReady(function(){

        	var comboPeriodo = new Ext.form.ComboBox({
                store: [['3','3 meses'],['6','6 meses'],['9','9 meses'],['12','12 meses'],['24','24 meses']],
                typeAhead: true,
                forceSelection: true,
                triggerAction: 'all',
                fieldLabel: 'Vendas no Período',
                name: 'PERIODO',
                value: PERIODO
            });

            var simple = new Ext.FormPanel({
                labelWidth: 125,
                url:'list.php',
                frame:true,
                title: 'Filtro',
                bodyStyle:'padding:5px 5px 0',
                width: 400,
                defaults: {
                    width: 230
                },
                defaultType: 'textfield',
                standardSubmit: true,

                items: [{
                    inputType: 'hidden',
                    name: 'submitted',
                    value: '1'
                },{
                    inputType: 'hidden',
                    id: 'id',
                    name: 'id'
                },{
                    fieldLabel: 'Código',
                    name: 'CODIGO',
                    value: CODIGO
                },{
                    fieldLabel: 'Descrição',
                    name: 'DESCRICAO',
                    value: DESCRICAO
                }, 
                    comboCategorias, comboFornecedores, comboAtivo
                <?php 
                    if($perfil == 'SUPERVISOR' || $perfil == 'ADMINISTRADOR') {
                        echo ",comboPeriodo";
                    }
                ?>
                ],
                buttons: [{
                    text: 'Buscar',
                    handler: function() {
                        simple.getForm().getEl().dom.action = 'estoque-geral.php';
                        simple.getForm().getEl().dom.method = 'POST';
                        simple.getForm().submit();
                    }
                },{
                    text: 'Cancelar',
                    handler: function() {
                        document.location.href = '../index.php';
                    }
                },{
                    text: 'Gerar Excel',
                    handler: function() {
                        simple.getForm().getEl().dom.action = 'estoque-geral-excel.php';
                        simple.getForm().getEl().dom.method = 'POST';
                        simple.getForm().submit();
                    }
                }]
            });
            simple.render('filtro');
        });
        </script>
    </head>
<body>
<div id="filtro" style="padding: 20px"></div>
<div id="estoque" style="padding-left: 20px; padding-bottom: 20px;">
<table border="1" cellpadding="0" cellspacing="0" style="font-family: verdana; font-size: 11px">
    <tr style="font-weight: bold; background-color: rgb(192,192,192);">
        <td style="width: 70px;text-align: center;">Código</td>
        <td style="width: 350px">Descrição</td>
        <?php 
            if($perfil == 'SUPERVISOR' || $perfil == 'ADMINISTRADOR') {
                echo "<td style='width: 70px; text-align: center;'>Custo</td>";    
            }
        ?>
        <td style="width: 60px; text-align: center;">Venda</td>
        <td style="width: 60px; text-align: center;">QG</td>
        <td style="width: 60px; text-align: center;">Beiramar</td>
        <td style="width: 60px; text-align: center;">Itaguaçu</td>
        <td style="width: 60px; text-align: center;">Mueller</td>
        <td style="width: 60px; text-align: center;">Mueller Depósito</td>
        <td style="width: 60px; text-align: center;">Total</td>
        <?php 
            if($perfil == 'SUPERVISOR' || $perfil == 'ADMINISTRADOR') {
                echo "<td style='width: 60px; text-align: center;'>Vendas Período</td>";    
            }
        ?>
    </tr>
    <?php
        $totalGeral = array(0,0,0,0,0,0);
        $custoGeral = array(0,0,0,0,0,0);
        $vendaGeral = array(0,0,0,0,0,0);
        if($nbrows > 0) {
            $fornecedor = null;
            while($rec = mysqli_fetch_array($result)){
                $total = $rec['QG'] + $rec['BEIRAMAR'] + $rec['ITAGUACU'] + $rec['MUELLER'] + $rec['MUELLER_DEPOSITO'];
                $custo = $total * $rec['VALOR_CUSTO'];
                $fornecedorNovo = $rec['FORNECEDOR'];
                if($fornecedor != $fornecedorNovo) {
                    echo "</tr><tr><td style='text-align: center; background-color: rgb(192,192,192); font-weight: bold;' colspan=13>$fornecedorNovo</td></tr>";
                    $fornecedor = $fornecedorNovo;    
                }
                echo "<tr>
                		<td style='text-align: center;'>{$rec['CODIGO']}</td>
                		<td nowrap>{$rec['DESCRICAO']}</td>";
                
                if($perfil == 'SUPERVISOR' || $perfil == 'ADMINISTRADOR') {
                    echo "<td style='text-align: center;'>".number_format($rec['VALOR_CUSTO'], 2, ',', '.')."</td>";
                }
                echo "  <td style='text-align: center;'>".number_format($rec['VALOR_VENDA'], 2, ',', '.')."</td>
                        <td style='text-align: center;'>&nbsp;{$rec['QG']}</td>
                		<td style='text-align: center;'>&nbsp;{$rec['BEIRAMAR']}</td>
                		<td style='text-align: center;'>&nbsp;{$rec['ITAGUACU']}</td>
                		<td style='text-align: center;'>&nbsp;{$rec['MUELLER']}</td>
                		<td style='text-align: center;'>&nbsp;{$rec['MUELLER_DEPOSITO']}</td>
                		<td style='text-align: center; background-color: rgb(192,192,192); font-weight: bold;'>$total</td>";

                if($perfil == 'SUPERVISOR' || $perfil == 'ADMINISTRADOR') {
                    echo "<td style='text-align: center;'>&nbsp;{$rec['VENDAS_PERIODO']}</td>";
                }
                echo " </tr>";
                $totalGeral[0] += $rec['QG'];
                $totalGeral[1] += $rec['BEIRAMAR'];
                $totalGeral[2] += $rec['ITAGUACU'];
                $totalGeral[3] += $rec['MUELLER'];
                $totalGeral[4] += $rec['MUELLER_DEPOSITO'];
                $totalGeral[5] += $total;
                $custoGeral[0] += $rec['VALOR_CUSTO']* $rec['QG'];
                $custoGeral[1] += $rec['VALOR_CUSTO']* $rec['BEIRAMAR'];
                $custoGeral[2] += $rec['VALOR_CUSTO']* $rec['ITAGUACU'];
                $custoGeral[3] += $rec['VALOR_CUSTO']* $rec['MUELLER'];
                $custoGeral[4] += $rec['VALOR_CUSTO']* $rec['MUELLER_DEPOSITO'];
                $custoGeral[5] += $rec['VALOR_CUSTO']* $total;
                $vendaGeral[0] += $rec['VALOR_VENDA']* $rec['QG'];
                $vendaGeral[1] += $rec['VALOR_VENDA']* $rec['BEIRAMAR'];
                $vendaGeral[2] += $rec['VALOR_VENDA']* $rec['ITAGUACU'];
                $vendaGeral[3] += $rec['VALOR_VENDA']* $rec['MUELLER'];
                $vendaGeral[4] += $rec['VALOR_VENDA']* $rec['MUELLER_DEPOSITO'];
                $vendaGeral[5] += $rec['VALOR_VENDA']* $total;
            }
        }
    ?>
    <tr style="font-weight: bold; background-color: rgb(192,192,192);">
        <?php 
            if($perfil == 'SUPERVISOR' || $perfil == 'ADMINISTRADOR') {
                echo "<td colspan='4'>TOTAL</td>";                    
            } else {
                echo "<td colspan='3'>TOTAL</td>";                    
            }
        ?>
        <td style="text-align: center;"><?php echo $totalGeral[0] ?></td>
        <td style="text-align: center;"><?php echo $totalGeral[1] ?></td>
        <td style="text-align: center;"><?php echo $totalGeral[2] ?></td>
        <td style="text-align: center;"><?php echo $totalGeral[3] ?></td>
        <td style="text-align: center;"><?php echo $totalGeral[4] ?></td>
        <td style="text-align: center;"><?php echo $totalGeral[5] ?></td>
        <td style="text-align: center;" colspan="3">&nbsp;</td>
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
        <td style="width: 80px; text-align: center;"><?php echo number_format($custoGeral[5], 2, ',', '.') ?></td>
        <td style="width: 80px; text-align: center;" colspan="3">&nbsp;</td>
    </tr>
    <tr style="font-weight: bold; background-color: rgb(192,192,192);">
        <td style="width: 350px" colspan="4">VENDA TOTAL</td>
        <td style="width: 80px; text-align: center;"><?php echo number_format($vendaGeral[0], 2, ',', '.') ?></td>
        <td style="width: 80px; text-align: center;"><?php echo number_format($vendaGeral[1], 2, ',', '.') ?></td>
        <td style="width: 80px; text-align: center;"><?php echo number_format($vendaGeral[2], 2, ',', '.') ?></td>
        <td style="width: 80px; text-align: center;"><?php echo number_format($vendaGeral[3], 2, ',', '.') ?></td>
        <td style="width: 80px; text-align: center;"><?php echo number_format($vendaGeral[4], 2, ',', '.') ?></td>
        <td style="width: 80px; text-align: center;"><?php echo number_format($vendaGeral[5], 2, ',', '.') ?></td>
        <td style="width: 80px; text-align: center;" colspan="3">&nbsp;</td>
    </tr>
    <?php 
        }
    ?>
</table>
</div>