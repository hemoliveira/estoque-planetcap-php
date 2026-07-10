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
                }),
                    comboLojas
                ],
                buttons: [{
                    text: 'Buscar',
                    handler: function() {
                        simple.getForm().getEl().dom.action = 'cartoes-loja.php';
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
                <td colspan="6" style="width: 50px; text-align: center;"><?php echo $loja ?></td>
                <td rowspan="3" style="width: 50px; text-align: center;">Total</td>
            </tr>
            <tr style="font-weight: bold; background-color: rgb(192,192,192);">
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
            </tr>
            <?php 
                $sql = "SELECT VISA_CREDITO, VISA_DEBITO, MASTER_CREDITO, MASTER_DEBITO, AMEX_CREDITO, HIPERCARD_CREDITO FROM MOVIMENTO, LOJA LOJA WHERE DATA = ";
                $dataAtual = $dataInicial;
                $totVC = 0; $totVD = 0; $totMC = 0; $totMD = 0; $totAM = 0; $totHI = 0;
                while($dataAtual <= $dataFinal) {
                    $dados = mysqli_fetch_array(executeQuery($sql."'".$dataAtual."' AND ID_LOJA = LOJA.ID AND LOJA.NOME = '".$loja."'"));
                    $totLinha = ($dados['VISA_CREDITO'] ?? 0) + ($dados['VISA_DEBITO'] ?? 0) + ($dados['MASTER_CREDITO'] ?? 0) + ($dados['MASTER_DEBITO'] ?? 0) + ($dados['AMEX_CREDITO'] ?? 0) + ($dados['HIPERCARD_CREDITO'] ?? 0);
                    $totVC += ($dados['VISA_CREDITO'] ?? 0) ?? 0;
                    $totVD += ($dados['VISA_DEBITO'] ?? 0) ?? 0;
                    $totMC += ($dados['MASTER_CREDITO'] ?? 0) ?? 0;
                    $totMD += ($dados['MASTER_DEBITO'] ?? 0) ?? 0;
                    $totAM += ($dados['AMEX_CREDITO'] ?? 0) ?? 0;
                    $totHI += ($dados['HIPERCARD_CREDITO'] ?? 0) ?? 0;
            ?>
                    <tr style="text-align: center;">
                        <td><?php echo formataData($dataAtual) ?></td>
                        <td><?php echo ($dados['VISA_CREDITO'] ?? 0)==''?'&nbsp;':number_format(($dados['VISA_CREDITO'] ?? 0), 2, ',', '.')?></td>
                        <td><?php echo ($dados['VISA_DEBITO'] ?? 0)==''?'&nbsp;':number_format(($dados['VISA_DEBITO'] ?? 0), 2, ',', '.')?></td>
                        <td><?php echo ($dados['MASTER_CREDITO'] ?? 0)==''?'&nbsp;':number_format(($dados['MASTER_CREDITO'] ?? 0), 2, ',', '.')?></td>
                        <td><?php echo ($dados['MASTER_DEBITO'] ?? 0)==''?'&nbsp;':number_format(($dados['MASTER_DEBITO'] ?? 0), 2, ',', '.')?></td>
                        <td><?php echo ($dados['AMEX_CREDITO'] ?? 0)==''?'&nbsp;':number_format(($dados['AMEX_CREDITO'] ?? 0), 2, ',', '.')?></td>
                        <td><?php echo ($dados['HIPERCARD_CREDITO'] ?? 0)==''?'&nbsp;':number_format(($dados['HIPERCARD_CREDITO'] ?? 0), 2, ',', '.')?></td>
                        <td style="font-weight: bold; background-color: rgb(192,192,192);"><?php echo $totLinha==''?'&nbsp;':number_format($totLinha, 2, ',', '.')?></td>
                    </tr>
            <?php 
                    $dataAtual = adicionaDia($dataAtual);
                } 
            ?>
            <tr style="font-weight: bold; text-align: center; background-color: rgb(192,192,192);">
                <td>TOTAL</td>
                <td><?php echo number_format($totVC, 2, ',', '.')?></td>
                <td><?php echo number_format($totVD, 2, ',', '.')?></td>
                <td><?php echo number_format($totMC, 2, ',', '.')?></td>
                <td><?php echo number_format($totMD, 2, ',', '.')?></td>
                <td><?php echo number_format($totAM, 2, ',', '.')?></td>
                <td><?php echo number_format($totHI, 2, ',', '.')?></td>
                <td><?php echo number_format($totVC+$totVD+$totMC+$totMD+$totAM+$totHI, 2, ',', '.')?></td>
            </tr>
        </table>
    </div>        
    </body>
</html>
