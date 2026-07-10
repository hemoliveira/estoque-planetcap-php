<?php
include('../cabecalho.php');
include('perfil.php');
$postDataInicial = $postDataInicial ?? '';
$postDataFinal = $postDataFinal ?? '';
$postLoja = $postLoja ?? '';


$sql = "SELECT TROCA.ID, TROCA.DATA, ORIGEM.CODIGO AS CODIGO_ORIGEM, TROCA.QTDE_ORIGEM,";
$sql .= " DESTINO.CODIGO AS CODIGO_DESTINO, TROCA.QTDE_DESTINO, LOJA.NOME AS LOJA";
$sql .= " FROM TROCA, PRODUTO ORIGEM, PRODUTO DESTINO, LOJA, USUARIO_LOJA, USUARIO";
$sql .= " WHERE TROCA.ID_PRODUTO_ORIGEM = ORIGEM.ID";
$sql .= " AND TROCA.ID_PRODUTO_DESTINO = DESTINO.ID";
$sql .= " AND TROCA.ID_LOJA = LOJA.ID";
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
$sql .= " ORDER BY DATA DESC, LOJA.NOME LIMIT 100";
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
        <title>Troca de Produtos</title>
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
                { name: 'LOJA' },
                { name: 'CODIGO_ORIGEM' },
                { name: 'QTDE_ORIGEM' },
                { name: 'CODIGO_DESTINO' },
                { name: 'QTDE_DESTINO' }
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
                height:500,
                title:'Troca de Produtos',
                store: store,
                loadMask: true,
                layout: 'fit',
                viewConfig: {
                    forceFit: true
                },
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
                    width: 100,
                    sortable: true
                },{
                    header: "Código Origem",
                    dataIndex: 'CODIGO_ORIGEM',
                    width: 100,
                    sortable: true
                },{
                    header: "Qtde Entrada",
                    dataIndex: 'QTDE_ORIGEM',
                    width: 100,
                    sortable: true
                },{
                    header: "Código Destino",
                    dataIndex: 'CODIGO_DESTINO',
                    width: 100,
                    sortable: true
                },{
                    header: "Qtde Saída",
                    dataIndex: 'QTDE_DESTINO',
                    width: 100,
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
