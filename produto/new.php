<?php
include('../cabecalho.php');
include('../include/funcoes.php');
include('perfil.php');

$postSubmitted = $_POST['submitted'] ?? null;
$postCategoria = $_POST['CATEGORIA'] ?? '';
$postFornecedor = $_POST['FORNECEDOR'] ?? '';
$postValorCusto = $_POST['VALOR_CUSTO'] ?? '';
$postValorVenda = $_POST['VALOR_VENDA'] ?? '';
$postAtivo = $_POST['ATIVO'] ?? '';
$postCodigo = $_POST['CODIGO'] ?? '';
$postDescricao = $_POST['DESCRICAO'] ?? '';

if (isset($postSubmitted)) {
    $categoria = getIdCategoria($postCategoria);
    $fornecedor = getIdFornecedor($postFornecedor);

    $VALOR_CUSTO = str_replace(",",".",$postValorCusto);
    $VALOR_VENDA = str_replace(",",".",$postValorVenda);
    
    $ATIVO = $postAtivo == 'Sim' ? 1 : 0;
    
    $sql = "INSERT INTO PRODUTO (CODIGO, DESCRICAO, VALOR_CUSTO, VALOR_VENDA, ID_FORNECEDOR, ID_CATEGORIA, ATIVO, DATA_ATUALIZACAO, USUARIO)";
    $sql .= " VALUES ('{$postCodigo}', '{$postDescricao}', '$VALOR_CUSTO', '$VALOR_VENDA', '$fornecedor', '$categoria', $ATIVO , '".date('Y-m-d')."', '$username')";
    beginTransaction();
    executeQuery($sql);
    if(mysqli_errno($connection) == 1062){
        rollbackTransaction();
        echo "<script type='text/javascript'>";
        echo "Ext.onReady(function(){Ext.Msg.alert('Erro', 'Código de Produto já existe!');});";
        echo "</script>";
    } else {
        // cria os registros na tabela estoque
        $id = mysqli_insert_id($connection);
        $queryLojas = "SELECT LOJA.ID FROM LOJA WHERE PLANET = 1";
        $resultLojas = executeQuery($queryLojas);
        while($recLojas = mysqli_fetch_array($resultLojas)){
            $sql = "INSERT INTO ESTOQUE (ID_LOJA, ID_PRODUTO, QUANTIDADE) VALUES ({$recLojas['ID']} , $id, 0)";
            executeQuery($sql);
        }
        commitTransaction();
        
        // apresenta mensagem de sucesso
        echo "<script type='text/javascript'>";
        echo "function lista() {document.location.href = 'list.php'; }";
        echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Produto salvo com sucesso!',lista);});";
        echo "</script>";
    }
}
$categoriaValue = $postCategoria;
$categoriaAllowBlank = 'false';
include('../include/categorias.php');

$fornecedorValue = $postFornecedor;
$fornecedorAllowBlank = 'false';
include('../include/fornecedores.php');

$ativoValue = $postAtivo;
$ativoAllowBlank = 'false';
include('../include/ativo.php');
?>
<html>
    <head>
        <title>Cadastro Produto</title>
        <script type="text/javascript">
var CODIGO = '<?php echo $postCodigo?>';
        var DESCRICAO = '<?php echo $postDescricao?>';
        var VALOR_CUSTO = '<?php echo $postValorCusto?>';
        var VALOR_VENDA = '<?php echo $postValorVenda?>';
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
                    id: 'submitted',
                    name: 'submitted',
                    value: '1'
                },{
                    fieldLabel: 'Código',
                    name: 'CODIGO',
                    allowBlank:false,
                    value: CODIGO
                },{
                    fieldLabel: 'Descrição',
                    name: 'DESCRICAO',
                    allowBlank:false,
                    value: DESCRICAO
                },{
                    fieldLabel: 'Valor Custo',
                    name: 'VALOR_CUSTO',
                    allowBlank:false,
                    value: VALOR_CUSTO
                },{
                    fieldLabel: 'Valor Venda',
                    name: 'VALOR_VENDA',
                    allowBlank:false,
                    value: VALOR_VENDA
                }, 
                    comboCategorias, comboFornecedores, comboAtivo
                ],

                buttons: [{
                    text: 'Salvar',
                    handler: function() {
                        simple.getForm().getEl().dom.action = 'new.php';
                        simple.getForm().getEl().dom.method = 'POST';
                        simple.getForm().submit();
                    }
                },{
                    text: 'Cancelar',
                    handler: function() {
                        document.location.href = 'list.php';
                    }
                }]
            });
            simple.render('newForm');
        });
        </script>
    </head>
    <body>
        <p><div id="newForm" style="padding:20px"></div>
    </body>
</html>