<?php
include('../cabecalho.php');
include('../include/funcoes.php');
include('perfil.php');

$id = (int) ($_GET['id'] ?? 0);
$submitted = $_POST['submitted'] ?? null;
$row = [
    'ID' => '',
    'CODIGO' => '',
    'DESCRICAO' => '',
    'VALOR_CUSTO' => '',
    'VALOR_VENDA' => '',
    'CATEGORIA' => '',
    'FORNECEDOR' => '',
    'ATIVO' => 0
];

if ($id > 0) {
    if (isset($submitted)) {
        $fornecedor = getIdFornecedor($_POST['FORNECEDOR'] ?? '');
        $categoria = getIdCategoria($_POST['CATEGORIA'] ?? '');
        $postCodigo = $_POST['codigo'] ?? '';
        $postDescricao = $_POST['descricao'] ?? '';
        
        $valorCusto = str_replace(",",".",$_POST['valorCusto'] ?? '');
        $valorVenda = str_replace(",",".",$_POST['valorVenda'] ?? '');
    
        $ATIVO = ($_POST['ATIVO'] ?? '') == 'Sim' ? 1 : 0;
        
        $sql = "UPDATE PRODUTO SET CODIGO = '{$postCodigo}', DESCRICAO = '{$postDescricao}', VALOR_CUSTO = '$valorCusto', VALOR_VENDA = '$valorVenda', ID_FORNECEDOR = '$fornecedor', ID_CATEGORIA = '$categoria', ATIVO = $ATIVO, DATA_ATUALIZACAO = '".date('Y-m-d')."', USUARIO = '$username' WHERE ID = '$id'";
        executeQuery($sql);
        if(mysqli_errno($connection) == 1062){
            echo "<script type='text/javascript'>";
            echo "Ext.onReady(function(){Ext.Msg.alert('Erro', 'Código de Produto já existe!');});";
            echo "</script>";
        } else {
            echo "<script type='text/javascript'>";
            echo "function lista() {window.close();}";
            echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Produto atualizado com sucesso!',lista);});";
            echo "</script>";
        }
    }
    $fetched = mysqli_fetch_array(executeQuery("SELECT PRODUTO.*, FORNECEDOR.NOME AS FORNECEDOR, CATEGORIA.NOME AS CATEGORIA FROM PRODUTO, FORNECEDOR, CATEGORIA WHERE PRODUTO.ID_FORNECEDOR = FORNECEDOR.ID AND PRODUTO.ID_CATEGORIA = CATEGORIA.ID AND PRODUTO.ID = '$id'"));
    if ($fetched) {
        $row = $fetched;
    }
}
$categoriaValue = $row['CATEGORIA'];
$categoriaAllowBlank = 'false';
include('../include/categorias.php');

$fornecedorValue = $row['FORNECEDOR'];
$fornecedorAllowBlank = 'false';
include('../include/fornecedores.php');

$ativoValue = $row['ATIVO'] == 1 ? 'Sim' : 'Não';
$ativoAllowBlank = 'false';
include('../include/ativo.php');
?>
<html>
    <head>
        <title>Cadastro Produto</title>
        <script type="text/javascript">
            var id = '<?php echo $row['ID'] ?>';
            var codigo = '<?php echo $row['CODIGO'] ?>';
            var descricao = '<?php echo $row['DESCRICAO'] ?>';
            var valorCusto = '<?php echo str_replace(".",",",$row['VALOR_CUSTO'])?>';
            var valorVenda = '<?php echo str_replace(".",",",$row['VALOR_VENDA']) ?>';
        </script>
        <script type="text/javascript">
        Ext.onReady(function(){

            Ext.QuickTips.init();

            // turn on validation errors beside the field globally
            Ext.form.Field.prototype.msgTarget = 'side';

            var bd = Ext.getBody();

            var simple = new Ext.FormPanel({
                labelWidth: 75, // label settings here cascade unless overridden
                url:'list.php',
                frame:true,
                title: 'Cadastro Produto',
                bodyStyle:'padding:5px 5px 0',
                width: 350,
                defaults: {
                    width: 230
                },
                defaultType: 'textfield',
                standardSubmit: true,

                items: [
                {
                    inputType: 'hidden',
                    id: 'id',
                    name: 'id',
                    value: id
                },{
                    inputType: 'hidden',
                    id: 'submitted',
                    name: 'submitted',
                    value: '1'
                },{
                    fieldLabel: 'Código',
                    name: 'codigo',
                    allowBlank:false,
                    value: codigo
                },{
                    fieldLabel: 'Descrição',
                    name: 'descricao',
                    allowBlank:false,
                    value: descricao
                },{
                    fieldLabel: 'Valor Custo',
                    name: 'valorCusto',
                    allowBlank:false,
                    value: valorCusto
                },{
                    fieldLabel: 'Valor Venda',
                    name: 'valorVenda',
                    allowBlank:false,
                    value: valorVenda
                }, 
                    comboCategorias, comboFornecedores, comboAtivo
                ],

                buttons: [{
                    text: 'Salvar',
                    handler: function() {
                        simple.getForm().getEl().dom.action = 'edit.php?id='+id;
                        simple.getForm().getEl().dom.method = 'POST';
                        simple.getForm().submit();
                    }
                },{
                    text: 'Cancelar',
                    handler: function() {
                        window.close();
                    }
                }]
            });
            simple.render('form');
        });
        </script>
    </head>
    <body>
        <p><div id="form" style="padding:20px"></div>
    </body>
</html>