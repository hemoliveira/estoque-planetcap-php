<?php
include('../cabecalho.php');
include('perfil.php');

$nome = $_POST['NOME'] ?? '';
$query = "SELECT *, IF(ESTOQUE=1,'Sim','Não') AS ESTOQUE, IF(CONTROLE_CI=1,'Sim','Não') AS CONTROLE_CI, IF(CADASTRO=1,'Sim','Não') AS CADASTRO_CLIENTE FROM USUARIO";
$query = $query . " WHERE USERNAME LIKE '%{$nome}%'";
$query = $query . " ORDER BY USERNAME";
$result = executeQuery($query);
$nbrows = mysqli_num_rows($result);

echo "\n<script type='text/javascript'>\n";
if($nbrows>0){
    $arr = [];
    while($rec = mysqli_fetch_array($result)){
        $arr[] = $rec;
    }
    $jsonresult = json_encode($arr);
    echo 'var usuarios = {"total":"'.$nbrows.'","results":'.$jsonresult.'};';
} else {
    echo 'var usuarios = {"total":"0", "results":""};';
}
echo "</script>\n";
?>

<html>
    <head>
        <title>Usuários</title>
        <script type="text/javascript">
        <?php 
            echo "var nome = '". $nome ."';\n";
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
                    name: 'id'
                },{
                    fieldLabel: 'Nome',
                    name: 'NOME',
                    value: nome
                }],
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
            
            var store = new Ext.data.Store({
                proxy: new Ext.data.MemoryProxy(usuarios),
                reader: new Ext.data.JsonReader({
                    root: 'results',
                    totalProperty: 'total',
                    id: 'ID_USUARIO'
                }
                , [{ name: 'USERNAME' } ,
                    { name: 'PERFIL'},
                    { name: 'ESTOQUE'},
                    { name: 'CONTROLE_CI'},
                    { name: 'CADASTRO_CLIENTE'},
                ])
            });

            var grid = new Ext.grid.GridPanel({
                el:'lista',
                width:650,
                height:400,
                title:'Usuários',
                store: store,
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
                }), new Ext.Toolbar.Button({
                    text: 'Remover',
                    handler: function(){
                        Ext.MessageBox.confirm('Confirmação', 'Você tem certeza que quer remover o registro?', remover);
                    }
                })],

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
                    id: 'nome', // id assigned so we can apply custom css (e.g. .x-grid-col-topic b { color:#333 })
                    header: "Nome",
                    dataIndex: 'USERNAME',
                    width: 100,
                    sortable: true
                },{
                    header: "Perfil",
                    dataIndex: 'PERFIL',
                    width: 100,
                    sortable: true
                },{
                    header: "Controle CI",
                    dataIndex: 'CONTROLE_CI',
                    width: 100,
                    sortable: true
                },{
                    header: "Estoque",
                    dataIndex: 'ESTOQUE',
                    width: 100,
                    sortable: true
                },{
                    header: "Cadastro Cliente",
                    dataIndex: 'CADASTRO_CLIENTE',
                    width: 100,
                    sortable: true
                }]
            });
            
            // render it
            grid.render();

            store.load();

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
