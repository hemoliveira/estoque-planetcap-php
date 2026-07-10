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
        <title>Cartões</title>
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
                        simple.getForm().getEl().dom.action = 'cartoes.php';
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
    <div id="estoque" style="padding-left: 20px; padding-bottom: 20px;">
        <span style='font-family: verdana; font-size: 11px; font-weight: bold'>
            Relatório de Cartões de <?php echo "$dataInicial2 até $dataFinal2"?><br><br>
        <table border="1" cellpadding="0" cellspacing="0" style="font-family: verdana; font-size: 11px">
            <tr style="font-weight: bold; background-color: rgb(192,192,192);">
                <td rowspan="3" style="width: 50px;text-align: center;">Data</td>
                <td colspan="6" style="width: 50px; text-align: center;">Beiramar</td>
                <td colspan="6" style="width: 50px; text-align: center;">Itaguaçu</td>
                <td colspan="6" style="width: 50px; text-align: center;">Mueller</td>
                <td rowspan="3" style="width: 50px; text-align: center;">Total</td>
            </tr>
            <tr style="font-weight: bold; background-color: rgb(192,192,192);">
                <td colspan="2" style="width: 50px; text-align: center;">VISA</td>
                <td colspan="2" style="width: 50px; text-align: center;">MASTER</td>
                <td colspan="1" style="width: 50px; text-align: center;">AMEX</td>
                <td colspan="1" style="width: 50px; text-align: center;">HIPERCARD</td>
                <td colspan="2" style="width: 50px; text-align: center;">VISA</td>
                <td colspan="2" style="width: 50px; text-align: center;">MASTER</td>
                <td colspan="1" style="width: 50px; text-align: center;">AMEX</td>
                <td colspan="1" style="width: 50px; text-align: center;">HIPERCARD</td>
                <td colspan="2" style="width: 50px; text-align: center;">VISA</td>
                <td colspan="2" style="width: 50px; text-align: center;">MASTER</td>
                <td colspan="1" style="width: 50px; text-align: center;">AMEX</td>
                <td colspan="1" style="width: 50px; text-align: center;">HIPERCARD</td>
            </tr>
            <tr style="font-weight: bold; background-color: rgb(192,192,192);">
                <td style="width: 50px; text-align: center;">CRED</td>
                <td style="width: 50px; text-align: center;">DEB</td>
                <td style="width: 50px; text-align: center;">CRED</td>
                <td style="width: 50px; text-align: center;">DEB</td>
                <td style="width: 50px; text-align: center;">CRED</td>
                <td style="width: 50px; text-align: center;">CRED</td>
                <td style="width: 50px; text-align: center;">CRED</td>
                <td style="width: 50px; text-align: center;">DEB</td>
                <td style="width: 50px; text-align: center;">CRED</td>
                <td style="width: 50px; text-align: center;">DEB</td>
                <td style="width: 50px; text-align: center;">CRED</td>
                <td style="width: 50px; text-align: center;">CRED</td>
                <td style="width: 50px; text-align: center;">CRED</td>
                <td style="width: 50px; text-align: center;">DEB</td>
                <td style="width: 50px; text-align: center;">CRED</td>
                <td style="width: 50px; text-align: center;">DEB</td>
                <td style="width: 50px; text-align: center;">CRED</td>
                <td style="width: 50px; text-align: center;">CRED</td>
            </tr>
            <?php 
                $sql = "SELECT VISA_CREDITO, VISA_DEBITO, MASTER_CREDITO, MASTER_DEBITO, AMEX_CREDITO, HIPERCARD_CREDITO FROM MOVIMENTO WHERE DATA = ";
                $dataAtual = $dataInicial;
                $totBVC = 0; $totBVD = 0; $totBMC = 0; $totBMD = 0; $totBAM = 0; $totBHI = 0;
                $totIVC = 0; $totIVD = 0; $totIMC = 0; $totIMD = 0; $totIAM = 0; $totIHI = 0;
                $totMVC = 0; $totMVD = 0; $totMMC = 0; $totMMD = 0; $totMAM = 0; $totMHI = 0;
                while($dataAtual <= $dataFinal) {
                    $beiramar = mysqli_fetch_array(executeQuery($sql."'".$dataAtual."' AND ID_LOJA = 1"));
                    $itaguacu = mysqli_fetch_array(executeQuery($sql."'".$dataAtual."' AND ID_LOJA = 4"));
                    $mueller = mysqli_fetch_array(executeQuery($sql."'".$dataAtual."' AND ID_LOJA = 3"));
                    $totLinha = ($beiramar['VISA_CREDITO'] ?? 0) + ($beiramar['VISA_DEBITO'] ?? 0) + ($beiramar['MASTER_CREDITO'] ?? 0) + ($beiramar['MASTER_DEBITO'] ?? 0) + ($beiramar['AMEX_CREDITO'] ?? 0) + ($beiramar['HIPERCARD_CREDITO'] ?? 0) +
                                ($itaguacu['VISA_CREDITO'] ?? 0) + ($itaguacu['VISA_DEBITO'] ?? 0) + ($itaguacu['MASTER_CREDITO'] ?? 0) + ($itaguacu['MASTER_DEBITO'] ?? 0) + ($itaguacu['AMEX_CREDITO'] ?? 0) + ($itaguacu['HIPERCARD_CREDITO'] ?? 0) +
                                ($mueller['VISA_CREDITO'] ?? 0) + ($mueller['VISA_DEBITO'] ?? 0) + ($mueller['MASTER_CREDITO'] ?? 0) + ($mueller['MASTER_DEBITO'] ?? 0) + ($mueller['AMEX_CREDITO'] ?? 0) + ($mueller['HIPERCARD_CREDITO'] ?? 0);
                    $totBVC += ($beiramar['VISA_CREDITO'] ?? 0) ?? 0;
                    $totBVD += ($beiramar['VISA_DEBITO'] ?? 0) ?? 0;
                    $totBMC += ($beiramar['MASTER_CREDITO'] ?? 0) ?? 0;
                    $totBMD += ($beiramar['MASTER_DEBITO'] ?? 0) ?? 0;
                    $totBAM += ($beiramar['AMEX_CREDITO'] ?? 0) ?? 0;
                    $totBHI += ($beiramar['HIPERCARD_CREDITO'] ?? 0) ?? 0;
                    $totIVC += ($itaguacu['VISA_CREDITO'] ?? 0) ?? 0;
                    $totIVD += ($itaguacu['VISA_DEBITO'] ?? 0) ?? 0;
                    $totIMC += ($itaguacu['MASTER_CREDITO'] ?? 0) ?? 0;
                    $totIMD += ($itaguacu['MASTER_DEBITO'] ?? 0) ?? 0;
                    $totIAM += ($itaguacu['AMEX_CREDITO'] ?? 0) ?? 0;
                    $totIHI += ($itaguacu['HIPERCARD_CREDITO'] ?? 0) ?? 0;
                    $totMVC += ($mueller['VISA_CREDITO'] ?? 0) ?? 0;
                    $totMVD += ($mueller['VISA_DEBITO'] ?? 0) ?? 0;
                    $totMMC += ($mueller['MASTER_CREDITO'] ?? 0) ?? 0;
                    $totMMD += ($mueller['MASTER_DEBITO'] ?? 0) ?? 0;
                    $totMAM += ($mueller['AMEX_CREDITO'] ?? 0) ?? 0;
                    $totMHI += ($mueller['HIPERCARD_CREDITO'] ?? 0) ?? 0;
            ?>
                    <tr style="text-align: center;">
                        <td><?php echo formataData($dataAtual) ?></td>
                        <td><?php echo ($beiramar['VISA_CREDITO'] ?? 0)==''?'&nbsp;':number_format(($beiramar['VISA_CREDITO'] ?? 0), 2, ',', '.')?></td>
                        <td><?php echo ($beiramar['VISA_DEBITO'] ?? 0)==''?'&nbsp;':number_format(($beiramar['VISA_DEBITO'] ?? 0), 2, ',', '.')?></td>
                        <td><?php echo ($beiramar['MASTER_CREDITO'] ?? 0)==''?'&nbsp;':number_format(($beiramar['MASTER_CREDITO'] ?? 0), 2, ',', '.')?></td>
                        <td><?php echo ($beiramar['MASTER_DEBITO'] ?? 0)==''?'&nbsp;':number_format(($beiramar['MASTER_DEBITO'] ?? 0), 2, ',', '.')?></td>
                        <td><?php echo ($beiramar['AMEX_CREDITO'] ?? 0)==''?'&nbsp;':number_format(($beiramar['AMEX_CREDITO'] ?? 0), 2, ',', '.')?></td>
                        <td><?php echo ($beiramar['HIPERCARD_CREDITO'] ?? 0)==''?'&nbsp;':number_format(($beiramar['HIPERCARD_CREDITO'] ?? 0), 2, ',', '.')?></td>
                        <td><?php echo ($itaguacu['VISA_CREDITO'] ?? 0)==''?'&nbsp;':number_format(($itaguacu['VISA_CREDITO'] ?? 0), 2, ',', '.')?></td>
                        <td><?php echo ($itaguacu['VISA_DEBITO'] ?? 0)==''?'&nbsp;':number_format(($itaguacu['VISA_DEBITO'] ?? 0), 2, ',', '.')?></td>
                        <td><?php echo ($itaguacu['MASTER_CREDITO'] ?? 0)==''?'&nbsp;':number_format(($itaguacu['MASTER_CREDITO'] ?? 0), 2, ',', '.')?></td>
                        <td><?php echo ($itaguacu['MASTER_DEBITO'] ?? 0)==''?'&nbsp;':number_format(($itaguacu['MASTER_DEBITO'] ?? 0), 2, ',', '.')?></td>
                        <td><?php echo ($itaguacu['AMEX_CREDITO'] ?? 0)==''?'&nbsp;':number_format(($itaguacu['AMEX_CREDITO'] ?? 0), 2, ',', '.')?></td>
                        <td><?php echo ($itaguacu['HIPERCARD_CREDITO'] ?? 0)==''?'&nbsp;':number_format(($itaguacu['HIPERCARD_CREDITO'] ?? 0), 2, ',', '.')?></td>
                        <td><?php echo ($mueller['VISA_CREDITO'] ?? 0)==''?'&nbsp;':number_format(($mueller['VISA_CREDITO'] ?? 0), 2, ',', '.')?></td>
                        <td><?php echo ($mueller['VISA_DEBITO'] ?? 0)==''?'&nbsp;':number_format(($mueller['VISA_DEBITO'] ?? 0), 2, ',', '.')?></td>
                        <td><?php echo ($mueller['MASTER_CREDITO'] ?? 0)==''?'&nbsp;':number_format(($mueller['MASTER_CREDITO'] ?? 0), 2, ',', '.')?></td>
                        <td><?php echo ($mueller['MASTER_DEBITO'] ?? 0)==''?'&nbsp;':number_format(($mueller['MASTER_DEBITO'] ?? 0), 2, ',', '.')?></td>
                        <td><?php echo ($mueller['AMEX_CREDITO'] ?? 0)==''?'&nbsp;':number_format(($mueller['AMEX_CREDITO'] ?? 0), 2, ',', '.')?></td>
                        <td><?php echo ($mueller['HIPERCARD_CREDITO'] ?? 0)==''?'&nbsp;':number_format(($mueller['HIPERCARD_CREDITO'] ?? 0), 2, ',', '.')?></td>
                        <td style="font-weight: bold; background-color: rgb(192,192,192);"><?php echo $totLinha==''?'&nbsp;':number_format($totLinha, 2, ',', '.')?></td>
                    </tr>
            <?php 
                    $dataAtual = adicionaDia($dataAtual);
                } 
            ?>
            <tr style="font-weight: bold; text-align: center; background-color: rgb(192,192,192);">
                <td>TOTAL</td>
                <td><?php echo number_format($totBVC, 2, ',', '.')?></td>
                <td><?php echo number_format($totBVD, 2, ',', '.')?></td>
                <td><?php echo number_format($totBMC, 2, ',', '.')?></td>
                <td><?php echo number_format($totBMD, 2, ',', '.')?></td>
                <td><?php echo number_format($totBAM, 2, ',', '.')?></td>
                <td><?php echo number_format($totBHI, 2, ',', '.')?></td>
                <td><?php echo number_format($totIVC, 2, ',', '.')?></td>
                <td><?php echo number_format($totIVD, 2, ',', '.')?></td>
                <td><?php echo number_format($totIMC, 2, ',', '.')?></td>
                <td><?php echo number_format($totIMD, 2, ',', '.')?></td>
                <td><?php echo number_format($totIAM, 2, ',', '.')?></td>
                <td><?php echo number_format($totIHI, 2, ',', '.')?></td>
                <td><?php echo number_format($totMVC, 2, ',', '.')?></td>
                <td><?php echo number_format($totMVD, 2, ',', '.')?></td>
                <td><?php echo number_format($totMMC, 2, ',', '.')?></td>
                <td><?php echo number_format($totMMD, 2, ',', '.')?></td>
                <td><?php echo number_format($totMAM, 2, ',', '.')?></td>
                <td><?php echo number_format($totMHI, 2, ',', '.')?></td>
                <td><?php echo number_format($totBVC+$totBVD+$totBMC+$totBMD+$totBAM+$totBHI+$totIVC+$totIVD+$totIMC+$totIMD+$totIAM+$totIHI+$totMVC+$totMVD+$totMMC+$totMMD+$totMAM+$totMHI, 2, ',', '.')?></td>
            </tr>
        </table>
    </div>        
    </body>
</html>
