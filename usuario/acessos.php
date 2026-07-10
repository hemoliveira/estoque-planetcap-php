<?php
include('../cabecalho.php');
include('perfil.php');

$sql = "SELECT * FROM USUARIO_ACESSO WHERE 1=1";
$postDataInicial = $_POST['DATA_INICIAL'] ?? '';
$postDataFinal = $_POST['DATA_FINAL'] ?? '';

if($postDataInicial != '') {
    $dataInicial = $postDataInicial;
    $dataInicial2 = $postDataInicial;
    $dataInicial = substr($dataInicial, 6,9)."-".substr($dataInicial, 3,2)."-".substr($dataInicial, 0,2);
    $sql .= " AND DATA >= '{$dataInicial}'";
}
if($postDataFinal != '') {
    $dataFinal = $postDataFinal;
    $dataFinal2 = $postDataFinal;
    $dataFinal = substr($dataFinal, 6,9)."-".substr($dataFinal, 3,2)."-".(substr($dataFinal, 0,2)+1);
    $sql .= " AND DATA <= '{$dataFinal}'";
}
if($postDataInicial == '' && $postDataFinal == ''){
    $data = date('d-m-Y');
    $dataInicial = substr($data, 6,9)."-".substr($data, 3,2)."-".substr($data, 0,2);
    $dataFinal = substr($data, 6,9)."-".substr($data, 3,2)."-".(substr($data, 0,2)+1);
    $dataInicial2 = substr($data, 0,2)."/".substr($data, 3,2)."/".substr($data, 6,9);
    $dataFinal2 = (substr($data, 0,2)+1)."/".substr($data, 3,2)."/".substr($data, 6,9);
    $sql .= " AND DATA >= '{$dataInicial}'";
    $sql .= " AND DATA <= '{$dataFinal}'";
}
$sql .= " ORDER BY DATA";
$result = executeQuery($sql);
$nbrows = mysqli_num_rows($result);
?>
<html>
    <head>
        <title>Histórico Acesso Usuários</title>
        <script type="text/javascript">
        <?php 
            echo "var dataInicial = '". $postDataInicial ."';\n";
            echo "var dataFinal = '". $postDataFinal ."';\n";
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
                    id: 'id',
                    name: 'id',
                    value: id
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
                })
                ],
                buttons: [{
                    text: 'Buscar',
                    handler: function() {
                        simple.getForm().getEl().dom.action = 'acessos.php';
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
        <div id="acessos" style="padding-left: 20px; padding-bottom: 20px;">
        <span style='font-family: verdana; font-size: 11px; font-weight: bold'>
            Relatório de Acessos de <?php echo "$dataInicial2 até $dataFinal2"?><br><br>
            <table border="1" cellpadding="0" cellspacing="0" style="font-family: verdana; font-size: 11px">
                <tr style="font-weight: bold; background-color: rgb(192,192,192); text-align: center;">
                    <td style="width: 150px;">Usuário</td>
                    <td style="width: 200px">Data</td>
                    <td style="width: 150px;">Sistema</td>
                    <td style="width: 150px;">IP</td>
                </tr>
                <?php
                if($nbrows>0){
                    while($rec = mysqli_fetch_array($result)){
                        echo "<tr height='20px' style='text-align: center;'>";
                        echo "	<td>{$rec['USERNAME']}</td>\n";
                        $data = $rec['DATA'];
                        $data = substr($data,8,2)."/".substr($data,5,2)."/".substr($data,0,4)." - ".substr($data,11,2).":".substr($data,14,2).":".substr($data,17,2);
                        echo "	<td>$data</td>\n";
                        echo "	<td>{$rec['SISTEMA']}</td>\n";
                        echo "	<td>{$rec['IP']}</td>\n";
                        echo "</tr>";
                    }
                }
                ?>
            </table>
        </div>
    </body>
</html>
