<?php
include('../cabecalho.php');
include('../include/funcoes.php');
include('perfil.php');
$postDataInicial = $postDataInicial ?? '';
$postDataFinal = $postDataFinal ?? '';
$postLoja = $postLoja ?? '';


$sql = "SELECT DANIFICADO.ID, DANIFICADO.DATA, LOJA.NOME AS LOJA";
$sql .= " FROM DANIFICADO, LOJA, USUARIO_LOJA, USUARIO";
$sql .= " WHERE DANIFICADO.ID_LOJA = LOJA.ID";
$sql .= " AND LOJA.ID = USUARIO_LOJA.ID_LOJA";
$sql .= " AND USUARIO_LOJA.ID_USUARIO = USUARIO.ID_USUARIO";
$sql .= " AND USUARIO.USERNAME = '$username'";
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
if($postLoja != '') {
    $sql .= " AND LOJA.NOME = '{$postLoja}'";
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

$lojaValue = $postLoja;
$lojaAllowBlank = 'true';
include('../include/lojas.php');
?>

<html>
    <head>
        <title>Produtos Danificados</title>
        <script type="text/javascript">
        <?php 
            echo "var dataInicial = '". $postDataInicial."';\n";
            echo "var dataFinal = '". $postDataFinal."';\n";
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
                { name: 'LOJA' }
                ])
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
                    comboLojas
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
                title:'Produtos Danificados',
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
                    header: "Loja",
                    dataIndex: 'LOJA',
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
