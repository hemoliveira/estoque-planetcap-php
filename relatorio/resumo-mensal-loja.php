<?php
include('../cabecalho.php');
include('../include/funcoes.php');

if($perfil != 'ADMINISTRADOR') {
    header("Location: $contexto/index.php");
}

$postLoja = $_POST['LOJA'] ?? '';
$postDataInicial = $_POST['DATA_INICIAL'] ?? '';
$postDataFinal = $_POST['DATA_FINAL'] ?? '';
$postCodigo = $_POST['CODIGO'] ?? '';

$lojaValue = $postLoja;
$lojaAllowBlank = 'true';
include('../include/lojas.php');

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
?>
<html>
    <head>
        <title>Resumo Mensal</title>
        <script type="text/javascript">
        <?php 
            echo "var dataInicial = '". $postDataInicial."';\n";
            echo "var dataFinal = '". $postDataFinal."';\n";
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
                    comboLojas
                ],
                buttons: [{
                    text: 'Buscar',
                    handler: function() {
                        simple.getForm().getEl().dom.action = 'resumo-mensal-loja.php';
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
    <div id="estoque" style="padding: 20px;">
        <span style='font-family: verdana; font-size: 11px; font-weight: bold'>
            Resumo Mensal de <?php echo "$dataInicial2 até $dataFinal2"?><br><br>
        <table border="1" cellpadding="0" cellspacing="0" style="font-family: verdana; font-size: 11px">
            <tr style="font-weight: bold; background-color: rgb(192,192,192);">
                <td rowspan="2" style="text-align: center;">Data</td>
                <td colspan="8" style="text-align: center;"><?php echo $loja ?></td>
            </tr>
            <tr style="font-weight: bold; background-color: rgb(192,192,192);">
                <td style="width: 50px; text-align: center;">Mov. Total</td>
                <td style="width: 50px; text-align: center;">BB</td>
                <td style="width: 50px; text-align: center;">BL</td>
                <td style="width: 50px; text-align: center;">PL</td>
                <td style="width: 50px; text-align: center;">CRIA</td>
                <td style="width: 50px; text-align: center;">ACESS</td>
                <td style="width: 50px; text-align: center;">COSTU</td>
                <td style="width: 50px; text-align: center;">MODA PRAIA</td>
            </tr>
            <?php
                $sql = "SELECT MOVIMENTO_TOTAL, PLANOS, CRIACOES, ACESSORIOS, COSTURAS, MODA_PRAIA, QTDE_BONES_BORDADOS, QTDE_BONES_LISOS FROM MOVIMENTO, LOJA LOJA WHERE DATA = ";
                $dataAtual = $dataInicial;
                $totMT = 0; $totBB = 0; $totBL = 0; $totPL = 0; $totCR = 0; $totAC = 0; $totCO = 0; $totMD = 0;
                while($dataAtual <= $dataFinal) {
                    $dados = mysqli_fetch_array(executeQuery($sql."'".$dataAtual."' AND ID_LOJA = LOJA.ID AND LOJA.NOME = '".$loja."'"));
                    $totMT += $dados['MOVIMENTO_TOTAL'] ?? 0;
                    $totBB += $dados['QTDE_BONES_BORDADOS'] ?? 0;
                    $totBL += $dados['QTDE_BONES_LISOS'] ?? 0;
                    $totPL += $dados['PLANOS'] ?? 0;
                    $totCR += $dados['CRIACOES'] ?? 0;
                    $totAC += $dados['ACESSORIOS'] ?? 0;
                    $totCO += $dados['COSTURAS'] ?? 0;
                    $totMD += $dados['MODA_PRAIA'] ?? 0;
             ?>
                    <tr style="text-align: center">
                        <td><?php echo formataData($dataAtual) ?></td>
                        <td><?php echo ($dados['MOVIMENTO_TOTAL'] ?? '') == ''?'&nbsp;':number_format($dados['MOVIMENTO_TOTAL'] ?? 0, 2, ',', '.')?></td>
                        <td><?php echo ($dados['QTDE_BONES_BORDADOS'] ?? '') == ''?'&nbsp;':$dados['QTDE_BONES_BORDADOS'] ?? ''?></td>
                        <td><?php echo ($dados['QTDE_BONES_LISOS'] ?? '') == ''?'&nbsp;':$dados['QTDE_BONES_LISOS'] ?? ''?></td>
                        <td><?php echo ($dados['PLANOS'] ?? '') == ''?'&nbsp;':number_format($dados['PLANOS'] ?? 0, 2, ',', '.')?></td>
                        <td><?php echo ($dados['CRIACOES'] ?? '') == ''?'&nbsp;':number_format($dados['CRIACOES'] ?? 0, 2, ',', '.')?></td>
                        <td><?php echo ($dados['ACESSORIOS'] ?? '') == ''?'&nbsp;':number_format($dados['ACESSORIOS'] ?? 0, 2, ',', '.')?></td>
                        <td><?php echo ($dados['COSTURAS'] ?? '') == ''?'&nbsp;':number_format($dados['COSTURAS'] ?? 0, 2, ',', '.')?></td>
                        <td><?php echo ($dados['MODA_PRAIA'] ?? '') == ''?'&nbsp;':number_format($dados['MODA_PRAIA'] ?? 0, 2, ',', '.')?></td>
                    </tr>
            <?php 
                    $dataAtual = adicionaDia($dataAtual);
                }
            ?>
            <tr style="font-weight: bold; text-align: center; background-color: rgb(192,192,192);">
                <td>TOTAL</td>
                <td><?php echo number_format($totMT, 2, ',', '.')?></td>
                <td><?php echo $totBB?></td>
                <td><?php echo $totBL?></td>
                <td><?php echo number_format($totPL, 2, ',', '.')?></td>
                <td><?php echo number_format($totCR, 2, ',', '.')?></td>
                <td><?php echo number_format($totAC, 2, ',', '.')?></td>
                <td><?php echo number_format($totCO, 2, ',', '.')?></td>
                <td><?php echo number_format($totMD, 2, ',', '.')?></td>
            </tr>
        </table>
        <br>
        <table width="250" border="0" cellpadding="0" cellspacing="0" style="font-family: verdana; font-size: 11px; font-weight: bold;">
            <tr>
                <td>TOTAL MOVIMENTO</td>
                <td style="text-align: center"><?php echo number_format($totMT, 2, ',', '.')?></td>
            </tr>
            <tr>
                <td>TOTAL BB</td>
                <td style="text-align: center"><?php echo $totBB?></td>
            </tr>
            <tr>
                <td>TOTAL BL</td>
                <td style="text-align: center"><?php echo $totBL?></td>
            </tr>
            <tr>
                <td>TOTAL PLANOS</td>
                <td style="text-align: center"><?php echo number_format($totPL, 2, ',', '.')?></td>
            </tr>
            <tr>
                <td>TOTAL CRIACOES</td>
                <td style="text-align: center"><?php echo number_format($totCR, 2, ',', '.')?></td>
            </tr>
            <tr>
                <td>TOTAL ACESSORIOS</td>
                <td style="text-align: center"><?php echo number_format($totAC, 2, ',', '.')?></td>
            </tr>
            <tr>
                <td>TOTAL COSTURAS</td>
                <td style="text-align: center"><?php echo number_format($totCO, 2, ',', '.')?></td>
            </tr>
            <tr>
                <td>TOTAL MODA PRAIA</td>
                <td style="text-align: center"><?php echo number_format($totMD, 2, ',', '.')?></td>
            </tr>
        </table>
    </div>        
    </body>
</html>
