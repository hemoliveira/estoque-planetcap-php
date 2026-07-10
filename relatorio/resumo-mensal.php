<?php
include('../cabecalho.php');
include('../include/funcoes.php');

if($perfil != 'ADMINISTRADOR') {
    header("Location: $contexto/index.php");
}

$postDataInicial = $_POST['DATA_INICIAL'] ?? '';
$postDataFinal = $_POST['DATA_FINAL'] ?? '';
$postCodigo = $_POST['CODIGO'] ?? '';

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
                })],
                buttons: [{
                    text: 'Buscar',
                    handler: function() {
                        simple.getForm().getEl().dom.action = 'resumo-mensal.php';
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
                <td colspan="8" style="text-align: center;">Beiramar</td>
                <td colspan="8" style="text-align: center;">Itaguaçu</td>
                <td colspan="8" style="text-align: center;">Mueller</td>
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
                <td style="width: 50px; text-align: center;">Mov. Total</td>
                <td style="width: 50px; text-align: center;">BB</td>
                <td style="width: 50px; text-align: center;">BL</td>
                <td style="width: 50px; text-align: center;">PL</td>
                <td style="width: 50px; text-align: center;">CRIA</td>
                <td style="width: 50px; text-align: center;">ACESS</td>
                <td style="width: 50px; text-align: center;">COSTU</td>
                <td style="width: 50px; text-align: center;">MODA PRAIA</td>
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
                $sql = "SELECT MOVIMENTO_TOTAL, PLANOS, CRIACOES, ACESSORIOS, COSTURAS, MODA_PRAIA, QTDE_BONES_BORDADOS, QTDE_BONES_LISOS FROM MOVIMENTO WHERE DATA = ";
                $dataAtual = $dataInicial;
                $totBMT = 0; $totBBB = 0; $totBBL = 0; $totBPL = 0; $totBCR = 0; $totBAC = 0; $totBCO = 0; $totBMD = 0;
                $totIMT = 0; $totIBB = 0; $totIBL = 0; $totIPL = 0; $totICR = 0; $totIAC = 0; $totICO = 0; $totIMD = 0;
                $totMMT = 0; $totMBB = 0; $totMBL = 0; $totMPL = 0; $totMCR = 0; $totMAC = 0; $totMCO = 0; $totMMD = 0;
                while($dataAtual <= $dataFinal) {
                    $beiramar = mysqli_fetch_array(executeQuery($sql."'".$dataAtual."' AND ID_LOJA = 1"));
                    $itaguacu = mysqli_fetch_array(executeQuery($sql."'".$dataAtual."' AND ID_LOJA = 4"));
                    $mueller = mysqli_fetch_array(executeQuery($sql."'".$dataAtual."' AND ID_LOJA = 3"));
                    $totBMT += $beiramar['MOVIMENTO_TOTAL'] ?? 0;
                    $totBBB += $beiramar['QTDE_BONES_BORDADOS'] ?? 0;
                    $totBBL += $beiramar['QTDE_BONES_LISOS'] ?? 0;
                    $totBPL += $beiramar['PLANOS'] ?? 0;
                    $totBCR += $beiramar['CRIACOES'] ?? 0;
                    $totBAC += $beiramar['ACESSORIOS'] ?? 0;
                    $totBCO += $beiramar['COSTURAS'] ?? 0;
                    $totBMD += $beiramar['MODA_PRAIA'] ?? 0;
                    
                    $totIMT += $itaguacu['MOVIMENTO_TOTAL'] ?? 0;
                    $totIBB += $itaguacu['QTDE_BONES_BORDADOS'] ?? 0;
                    $totIBL += $itaguacu['QTDE_BONES_LISOS'] ?? 0;
                    $totIPL += $itaguacu['PLANOS'] ?? 0;
                    $totICR += $itaguacu['CRIACOES'] ?? 0;
                    $totIAC += $itaguacu['ACESSORIOS'] ?? 0;
                    $totICO += $itaguacu['COSTURAS'] ?? 0;
                    $totIMD += $itaguacu['MODA_PRAIA'] ?? 0;
                    
                    $totMMT += $mueller['MOVIMENTO_TOTAL'] ?? 0;
                    $totMBB += $mueller['QTDE_BONES_BORDADOS'] ?? 0;
                    $totMBL += $mueller['QTDE_BONES_LISOS'] ?? 0;
                    $totMPL += $mueller['PLANOS'] ?? 0;
                    $totMCR += $mueller['CRIACOES'] ?? 0;
                    $totMAC += $mueller['ACESSORIOS'] ?? 0;
                    $totMCO += $mueller['COSTURAS'] ?? 0;
                    $totMMD += $mueller['MODA_PRAIA'] ?? 0;
                    
             ?>
                    <tr style="text-align: center">
                        <td><?php echo formataData($dataAtual) ?></td>
                        <td><?php echo ($beiramar['MOVIMENTO_TOTAL'] ?? '')==''?'&nbsp;':number_format($beiramar['MOVIMENTO_TOTAL'] ?? 0, 2, ',', '.')?></td>
                        <td><?php echo ($beiramar['QTDE_BONES_BORDADOS'] ?? '')==''?'&nbsp;':$beiramar['QTDE_BONES_BORDADOS'] ?? ''?></td>
                        <td><?php echo ($beiramar['QTDE_BONES_LISOS'] ?? '')==''?'&nbsp;':$beiramar['QTDE_BONES_LISOS'] ?? ''?></td>
                        <td><?php echo ($beiramar['PLANOS'] ?? '')==''?'&nbsp;':number_format($beiramar['PLANOS'] ?? 0, 2, ',', '.')?></td>
                        <td><?php echo ($beiramar['CRIACOES'] ?? '')==''?'&nbsp;':number_format($beiramar['CRIACOES'] ?? 0, 2, ',', '.')?></td>
                        <td><?php echo ($beiramar['ACESSORIOS'] ?? '')==''?'&nbsp;':number_format($beiramar['ACESSORIOS'] ?? 0, 2, ',', '.')?></td>
                        <td><?php echo ($beiramar['COSTURAS'] ?? '')==''?'&nbsp;':number_format($beiramar['COSTURAS'] ?? 0, 2, ',', '.')?></td>
                        <td><?php echo ($beiramar['MODA_PRAIA'] ?? '')==''?'&nbsp;':number_format($beiramar['MODA_PRAIA'] ?? 0, 2, ',', '.')?></td>

                        <td><?php echo ($itaguacu['MOVIMENTO_TOTAL'] ?? '')==''?'&nbsp;':number_format($itaguacu['MOVIMENTO_TOTAL'] ?? 0, 2, ',', '.')?></td>
                        <td><?php echo ($itaguacu['QTDE_BONES_BORDADOS'] ?? '')==''?'&nbsp;':$itaguacu['QTDE_BONES_BORDADOS'] ?? ''?></td>
                        <td><?php echo ($itaguacu['QTDE_BONES_LISOS'] ?? '')==''?'&nbsp;':$itaguacu['QTDE_BONES_LISOS'] ?? ''?></td>
                        <td><?php echo ($itaguacu['PLANOS'] ?? '')==''?'&nbsp;':number_format($itaguacu['PLANOS'] ?? 0, 2, ',', '.')?></td>
                        <td><?php echo ($itaguacu['CRIACOES'] ?? '')==''?'&nbsp;':number_format($itaguacu['CRIACOES'] ?? 0, 2, ',', '.')?></td>
                        <td><?php echo ($itaguacu['ACESSORIOS'] ?? '')==''?'&nbsp;':number_format($itaguacu['ACESSORIOS'] ?? 0, 2, ',', '.')?></td>
                        <td><?php echo ($itaguacu['COSTURAS'] ?? '')==''?'&nbsp;':number_format($itaguacu['COSTURAS'] ?? 0, 2, ',', '.')?></td>
                        <td><?php echo ($itaguacu['MODA_PRAIA'] ?? '')==''?'&nbsp;':number_format($itaguacu['MODA_PRAIA'] ?? 0, 2, ',', '.')?></td>

                        <td><?php echo ($mueller['MOVIMENTO_TOTAL'] ?? '')==''?'&nbsp;':number_format($mueller['MOVIMENTO_TOTAL'] ?? 0, 2, ',', '.')?></td>
                        <td><?php echo ($mueller['QTDE_BONES_BORDADOS'] ?? '')==''?'&nbsp;':$mueller['QTDE_BONES_BORDADOS'] ?? ''?></td>
                        <td><?php echo ($mueller['QTDE_BONES_LISOS'] ?? '')==''?'&nbsp;':$mueller['QTDE_BONES_LISOS'] ?? ''?></td>
                        <td><?php echo ($mueller['PLANOS'] ?? '')==''?'&nbsp;':number_format($mueller['PLANOS'] ?? 0, 2, ',', '.')?></td>
                        <td><?php echo ($mueller['CRIACOES'] ?? '')==''?'&nbsp;':number_format($mueller['CRIACOES'] ?? 0, 2, ',', '.')?></td>
                        <td><?php echo ($mueller['ACESSORIOS'] ?? '')==''?'&nbsp;':number_format($mueller['ACESSORIOS'] ?? 0, 2, ',', '.')?></td>
                        <td><?php echo ($mueller['COSTURAS'] ?? '')==''?'&nbsp;':number_format($mueller['COSTURAS'] ?? 0, 2, ',', '.')?></td>
                        <td><?php echo ($mueller['MODA_PRAIA'] ?? '')==''?'&nbsp;':number_format($mueller['MODA_PRAIA'] ?? 0, 2, ',', '.')?></td>
                    </tr>
            <?php 
                    $dataAtual = adicionaDia($dataAtual);
                }
            ?>
            <tr style="font-weight: bold; text-align: center; background-color: rgb(192,192,192);">
                <td>TOTAL</td>
                <td><?php echo number_format($totBMT, 2, ',', '.')?></td>
                <td><?php echo $totBBB?></td>
                <td><?php echo $totBBL?></td>
                <td><?php echo number_format($totBPL, 2, ',', '.')?></td>
                <td><?php echo number_format($totBCR, 2, ',', '.')?></td>
                <td><?php echo number_format($totBAC, 2, ',', '.')?></td>
                <td><?php echo number_format($totBCO, 2, ',', '.')?></td>
                <td><?php echo number_format($totBMD, 2, ',', '.')?></td>
                <td><?php echo number_format($totIMT, 2, ',', '.')?></td>
                <td><?php echo $totIBB?></td>
                <td><?php echo $totIBL?></td>
                <td><?php echo number_format($totIPL, 2, ',', '.')?></td>
                <td><?php echo number_format($totICR, 2, ',', '.')?></td>
                <td><?php echo number_format($totIAC, 2, ',', '.')?></td>
                <td><?php echo number_format($totICO, 2, ',', '.')?></td>
                <td><?php echo number_format($totIMD, 2, ',', '.')?></td>
                <td><?php echo number_format($totMMT, 2, ',', '.')?></td>
                <td><?php echo $totMBB?></td>
                <td><?php echo $totMBL?></td>
                <td><?php echo number_format($totMPL, 2, ',', '.')?></td>
                <td><?php echo number_format($totMCR, 2, ',', '.')?></td>
                <td><?php echo number_format($totMAC, 2, ',', '.')?></td>
                <td><?php echo number_format($totMCO, 2, ',', '.')?></td>
                <td><?php echo number_format($totMMD, 2, ',', '.')?></td>
            </tr>
        </table>
        <br>
        <table width="250" border="0" cellpadding="0" cellspacing="0" style="font-family: verdana; font-size: 11px; font-weight: bold;">
            <tr>
                <td>TOTAL MOVIMENTO</td>
                <td style="text-align: center"><?php echo number_format($totBMT+$totIMT+$totMMT, 2, ',', '.')?></td>
            </tr>
            <tr>
                <td>TOTAL BB</td>
                <td style="text-align: center"><?php echo $totBBB+$totIBB+$totMBB?></td>
            </tr>
            <tr>
                <td>TOTAL BL</td>
                <td style="text-align: center"><?php echo $totBBL+$totIBL+$totMBL?></td>
            </tr>
            <tr>
                <td>TOTAL PLANOS</td>
                <td style="text-align: center"><?php echo number_format($totBPL+$totIPL+$totMPL, 2, ',', '.')?></td>
            </tr>
            <tr>
                <td>TOTAL CRIACOES</td>
                <td style="text-align: center"><?php echo number_format($totBCR+$totICR+$totMCR, 2, ',', '.')?></td>
            </tr>
            <tr>
                <td>TOTAL ACESSORIOS</td>
                <td style="text-align: center"><?php echo number_format($totBAC+$totIAC+$totMAC, 2, ',', '.')?></td>
            </tr>
            <tr>
                <td>TOTAL COSTURAS</td>
                <td style="text-align: center"><?php echo number_format($totBCO+$totICO+$totMCO, 2, ',', '.')?></td>
            </tr>
            <tr>
                <td>TOTAL MODA PRAIA</td>
                <td style="text-align: center"><?php echo number_format($totBMD+$totIMD+$totMMD, 2, ',', '.')?></td>
            </tr>
        </table>
    </div>        
    </body>
</html>
