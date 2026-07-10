<?php
include('../cabecalho.php');
include('perfil.php');

$postDataInicial = $_POST['DATA_INICIAL'] ?? '';
$postDataFinal = $_POST['DATA_FINAL'] ?? '';
$postLojaOrigem = $_POST['LOJA_ORIGEM'] ?? '';
$postLojaDestino = $_POST['LOJA_DESTINO'] ?? '';

$sql = "SELECT TRANSFERENCIA.ID, TRANSFERENCIA.DATA, LOJA_ORIGEM.NOME AS LOJA_ORIGEM, LOJA_DESTINO.NOME AS LOJA_DESTINO";
$sql .= " FROM TRANSFERENCIA, LOJA LOJA_ORIGEM, LOJA LOJA_DESTINO"; // USUARIO, USUARIO_LOJA USUARIO_LOJA_ORIGEM, USUARIO_LOJA USUARIO_LOJA_DESTINO,
$sql .= " WHERE TRANSFERENCIA.ID_LOJA_ORIGEM = LOJA_ORIGEM.ID";
$sql .= " AND TRANSFERENCIA.ID_LOJA_DESTINO = LOJA_DESTINO.ID";
//$sql .= " AND LOJA_ORIGEM.ID = USUARIO_LOJA_ORIGEM.ID_LOJA AND USUARIO_LOJA_ORIGEM.ID_USUARIO = USUARIO.ID_USUARIO";
//$sql .= " AND LOJA_DESTINO.ID = USUARIO_LOJA_DESTINO.ID_LOJA AND USUARIO_LOJA_DESTINO.ID_USUARIO = USUARIO.ID_USUARIO";
//$sql .= " AND USUARIO.USERNAME = '$username'";
$sql .= " AND (LOJA_ORIGEM.ID IN (SELECT ID_LOJA FROM USUARIO_LOJA, USUARIO WHERE USUARIO_LOJA.ID_USUARIO = USUARIO.ID_USUARIO AND USERNAME = '$username')";
$sql .= " 	   OR LOJA_DESTINO.ID IN (SELECT ID_LOJA FROM USUARIO_LOJA, USUARIO WHERE USUARIO_LOJA.ID_USUARIO = USUARIO.ID_USUARIO AND USERNAME = '$username'))";
if($postDataInicial != '') {
    $dataInicial = $postDataInicial;
    $dataInicial = substr($dataInicial, 6,9)."-".substr($dataInicial, 3,2)."-".substr($dataInicial, 0,2);
    $sql .= " AND DATA >= '{$dataInicial}'";
}
if($postDataFinal != '') {
    $dataFinal = $postDataFinal;
    $dataFinal = substr($dataFinal, 6,9)."-".substr($dataFinal, 3,2)."-".substr($dataFinal, 0,2);
    $sql .= " AND DATA <= '{$dataFinal}'";
}
if($postLojaOrigem != '') {
    $sql .= " AND LOJA_ORIGEM.NOME = '{$postLojaOrigem}'";
}
if($postLojaDestino != '') {
    $sql .= " AND LOJA_DESTINO.NOME = '{$postLojaDestino}'";
}
$sql .= " ORDER BY DATA DESC LIMIT 100";
$result = executeQuery($sql);
$nbrows = mysqli_num_rows($result);
echo "<script type='text/javascript'>";
if($nbrows>0){
    while($rec = mysqli_fetch_array($result)){
        $arr[] = $rec;
    }
    $jsonresult = json_encode($arr);
    echo 'var data = {"total":"'.$nbrows.'","results":'.$jsonresult.'};';
} else {
    echo 'var data = {"total":"0", "results":""};';
}
echo "</script>";

$lojaValue = '';
$lojaAllowBlank = 'true';
include('../include/lojas.php');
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
            ?>
        
        Ext.onReady(function(){

            var store = new Ext.data.Store({
                proxy: new Ext.data.MemoryProxy(data),
                reader: new Ext.data.JsonReader({
                    root: 'results',
                    totalProperty: 'total',
                    id: 'ID'
                }
                , [
                { name: 'DATA' },
                { name: 'LOJA_ORIGEM' },
                { name: 'LOJA_DESTINO' }
                ])
            });

            var comboLojaOrigem = new Ext.form.ComboBox({
                store: lojasStore,
                typeAhead: true,
                forceSelection: true,
                triggerAction: 'all',
                fieldLabel: 'Loja Origem',
                displayField:'NOME',
                name: 'LOJA_ORIGEM',
                value: lojaOrigem
            });
            
            var comboLojaDestino = new Ext.form.ComboBox({
                store: lojasStore,
                typeAhead: true,
                forceSelection: true,
                triggerAction: 'all',
                fieldLabel: 'Loja Destino',
                displayField:'NOME',
                name: 'LOJA_DESTINO',
                value: lojaDestino
            });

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
                }),
                    comboLojaOrigem, comboLojaDestino
                ],
                buttons: [{
                    text: 'Buscar',
                    handler: function() {
                        simple.getForm().getEl().dom.action = 'list.php';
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
            
            var grid = new Ext.grid.GridPanel({
                el:'lista',
                width:700,
                height:400,
                title:'Transferências',
                store: store,
                loadMask: true,
                layout: 'fit',

                tbar: [new Ext.Toolbar.Button({
                    text: 'Adicionar',
                    handler: function(){
                        document.location.href = 'new.php';
                    }
                }), new Ext.Toolbar.Button({
                    text: 'Editar',
                    handler: function(){
                        var id = selRecordStore['id'];
                        simple.getForm().findField('id').setValue(id);
                        simple.getForm().getEl().dom.action = 'edit.php';
                        simple.getForm().getEl().dom.method = 'POST';
                        simple.getForm().submit();
                    }
                })
                <?php 
                    if($perfil == 'ADMINISTRADOR') {
                        echo ", new Ext.Toolbar.Button({";
                        echo "  text: 'Remover',";
                        echo "  handler: function(){ Ext.MessageBox.confirm('Confirmação', 'Você tem certeza que quer remover o registro?', remover);}";
                        echo "})";
                    }
                ?>
                ],

                sm: new Ext.grid.RowSelectionModel({
                    singleSelect: true,
                    listeners: {
                        rowselect: function(smObj, rowIndex, record) {
                            selRecordStore = record;
                        }
                    }
                }),

                // grid columns
                columns:[{
                    id: 'data',
                    header: "Data",
                    dataIndex: 'DATA',
                    width: 100,
                    sortable: true
                },{
                    header: "Loja Origem",
                    dataIndex: 'LOJA_ORIGEM',
                    width: 200,
                    sortable: true
                },{
                    header: "Loja Destino",
                    dataIndex: 'LOJA_DESTINO',
                    width: 200,
                    sortable: true
                }]
            });

            // render it
            grid.render();

            store.load({
                params:{
                    start:0,
                    limit:5
                }
            });
            function remover(btn){
                if('yes' == btn){
                    var id = selRecordStore['id'];
                    simple.getForm().findField('id').setValue(id);
                    simple.getForm().getEl().dom.action = 'delete.php';
                    simple.getForm().getEl().dom.method = 'POST';
                    simple.getForm().submit();
                }
            }        
        });
        </script>
    </head>
    <body>
        <div id="filtro" style="padding: 20px"></div>
        <div id="lista" style="padding-left: 20px; padding-bottom: 20px"></div>
    </body>
</html>
