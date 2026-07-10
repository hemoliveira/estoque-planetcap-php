<?php
include('../cabecalho.php');
include('perfil.php');
$postCodigo = $postCodigo ?? '';
$postDescricao = $postDescricao ?? '';
$postCategoria = $postCategoria ?? '';
$postFornecedor = $postFornecedor ?? '';
$postAtivo = $postAtivo ?? '';


if(isset($_POST['filtro'])) {
    $query = "SELECT PRODUTO.ID, PRODUTO.CODIGO, PRODUTO.DESCRICAO, FORMAT(VALOR_CUSTO,2) AS VALOR_CUSTO, FORMAT(VALOR_VENDA,2) AS VALOR_VENDA,  FORNECEDOR.NOME AS FORNECEDOR, CATEGORIA.NOME AS CATEGORIA, IF(ATIVO=1,'Sim','Não') AS ATIVO FROM PRODUTO, FORNECEDOR, CATEGORIA";
    $query .= " WHERE PRODUTO.ID_FORNECEDOR = FORNECEDOR.ID AND PRODUTO.ID_CATEGORIA = CATEGORIA.ID AND CODIGO LIKE '%{$postCodigo}%'";
    $query .= " AND CATEGORIA.NOME LIKE '%{$postCategoria}%'";
    $query .= " AND FORNECEDOR.NOME LIKE '%{$postFornecedor}%'";
    if($postAtivo != '') {
        $ATIVO = $postAtivo == 'Sim' ? true : false;
        if($ATIVO) {
            $query = $query . " AND ATIVO = 1";
        } else {
            $query = $query . " AND ATIVO = 0";
        }
    }
    $query .= " AND DESCRICAO LIKE '%{$postDescricao}%' ORDER BY FORNECEDOR.ORDEM, PRODUTO.CODIGO";
    $result = executeQuery($query);
    $nbrows = mysqli_num_rows($result);
}
$categoriaValue = $postCategoria;
$categoriaAllowBlank = 'true';
include('../include/categorias.php');

$fornecedorValue = $postFornecedor;
$fornecedorAllowBlank = 'true';
include('../include/fornecedores.php');

$ativoValue = $postAtivo;
$ativoAllowBlank = 'true';
include('../include/ativo.php');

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
?>

<html>
    <head>
        <title>Produtos</title>
        <script type="text/javascript">
        <?php 
            echo "var codigo = '". $postCodigo."';\n";
            echo "var descricao = '". $postDescricao."';\n";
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
                { name: 'CODIGO' },
                { name: 'DESCRICAO' },
                { name: 'VALOR_CUSTO' },
                { name: 'VALOR_VENDA' },
                { name: 'FORNECEDOR' },
                { name: 'CATEGORIA' },
                { name: 'ATIVO' }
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
                    name: 'filtro',
                    value: '1'
                },{
                    inputType: 'hidden',
                    id: 'id',
                    name: 'id'
                },{
                    fieldLabel: 'Código',
                    name: 'CODIGO',
                    value: codigo
                },{
                    fieldLabel: 'Descrição',
                    name: 'DESCRICAO',
                    value: descricao
                }, 
                    comboCategorias, comboFornecedores, comboAtivo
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
                width:900,
                height:600,
                title:'Produtos',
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
                        window.open('edit.php?id='+selRecordStore['id'], "Produto", "location=0,status=0,scrollbars=0,width=400,height=450");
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
                    header: "Código",
                    dataIndex: 'CODIGO',
                    width: 80,
                    sortable: true
                },{
                    header: "Descrição",
                    dataIndex: 'DESCRICAO',
                    width: 300,
                    sortable: true
                },{
                    header: "Valor Custo",
                    dataIndex: 'VALOR_CUSTO',
                    width: 70,
                    sortable: true
                },{
                    header: "Valor Venda",
                    dataIndex: 'VALOR_VENDA',
                    width: 70,
                    sortable: true
                },{
                    header: "Categoria",
                    dataIndex: 'CATEGORIA',
                    width: 120,
                    sortable: true
                },{
                    header: "Fornecedor",
                    dataIndex: 'FORNECEDOR',
                    width: 120,
                    sortable: true
                },{
                    header: "Ativo",
                    dataIndex: 'ATIVO',
                    width: 50,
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
