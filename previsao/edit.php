<?php
include('../cabecalho.php');
include('../include/funcoes.php');
include('perfil.php');

$id = (int) ($_POST['id'] ?? 0);
$submitted = $_POST['submitted'] ?? null;
$disabled = 'false';
$data = $_POST['DATA'] ?? '';
$codigos = $_POST['codigo'] ?? [];
$quantidades = $_POST['quantidade'] ?? [];
$resultado = null;
$HISTORICO = '';

if ($id > 0) {
    if (isset($submitted)) {
        echo "<script type='text/javascript'>\n";
        echo "var id = '{$id}';\n";
        echo "var data = '{$data}';\n";
        echo "</script>";
        
        if(validaDados() && validaPrevisao()){
            $dataFormatted = substr($data, 6,9)."-".substr($data, 3,2)."-".substr($data, 0,2);
            
            $sql = "UPDATE PREVISAO SET DATA = '$dataFormatted', DATA_ATUALIZACAO = '".date('Y-m-d')."', USUARIO = '$username' WHERE ID = $id";
            beginTransaction();
            executeQuery($sql);
            if(mysqli_errno($connection) == 1062) {
                rollbackTransaction();
                // apresenta mensagem de erro
                echo "<script type='text/javascript'>";
                echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Já existe uma Previsão com esta data!');});";
                echo "</script>";
            } else {
                
                executeQuery("DELETE FROM PREVISAO_PRODUTO WHERE ID_PREVISAO = $id");
                
                // cria os registros na tabela entrada produto
                for($i = 0; $i < count($codigos); $i++){
                    $HISTORICO = $HISTORICO . "$codigos[$i]-$quantidades[$i]";
                    if($i + 1 != count($codigos)) {
                        $HISTORICO = $HISTORICO . ", ";
                    }
                    $sql = "INSERT INTO PREVISAO_PRODUTO (ID_PREVISAO, ID_PRODUTO, QUANTIDADE) VALUES ($id, ".getIdProduto($codigos[$i]).",$quantidades[$i])";
                    executeQuery($sql);
                }
                commitTransaction();
                
                // apresenta mensagem de sucesso
                echo "<script type='text/javascript'>";
                echo "function lista() {document.location.href = 'list.php'; }";
                echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Previsão salva com sucesso!',lista);});";
                echo "</script>";
            }
        }
    } else {
        $row = mysqli_fetch_array(executeQuery("SELECT PREVISAO.* FROM PREVISAO WHERE PREVISAO.ID = $id "));
        if ($row) {
            $data = $row['DATA'];
            $resultado = executeQuery("SELECT CODIGO, QUANTIDADE FROM PREVISAO_PRODUTO, PRODUTO WHERE PRODUTO.ID = PREVISAO_PRODUTO.ID_PRODUTO AND PREVISAO_PRODUTO.ID_PREVISAO = $id ORDER BY PRODUTO.CODIGO");
            echo "<script type='text/javascript'>\n";
            echo "var id = '{$row['ID']}';// row\n";
            echo "var data = '{$row['DATA']}';\n";
            echo "</script>";
            $disabled = verificaPermissaoEdicao($row['DATA']);
        }
    }
} else {
    echo "<script type='text/javascript'>\n";
    echo "var id = '';\n";
    echo "var data = '';\n";
    echo "</script>";
}

function validaPrevisao() {
    global $codigos, $id;
    $erro = '';
    for($i = 0; $i < count($codigos); $i++){
        if(validaPrevisaoProduto($codigos[$i])){
            $erro .= "Já existe Previsão para Produto: $codigos[$i]<br>";
        }
    }
    if(!empty($erro)) {
        echo "<script type='text/javascript'>";
        echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', '$erro');});";
        echo "</script>";
        return false;
    } else {
        return true;
    }
}

function validaPrevisaoProduto($codigo) {
    global $id;
    $existe = false;
    $query = "SELECT COUNT(*) FROM PRODUTO, PREVISAO_PRODUTO 
    		  WHERE PREVISAO_PRODUTO.ID_PRODUTO = PRODUTO.ID AND PRODUTO.CODIGO = '$codigo'
    		  AND PREVISAO_PRODUTO.ID_PREVISAO != $id";
    $result = executeQuery($query);
    $rec = mysqli_fetch_array($result);
    if($rec[0] >= 1){
        $existe = true;
    }
    return $existe;
}
?>
<html>
    <head>
        <title>Cadastro Previsão</title>
        <script type="text/javascript">
        Ext.onReady(function(){

            Ext.QuickTips.init();

            // turn on validation errors beside the field globally
            Ext.form.Field.prototype.msgTarget = 'side';

            var bd = Ext.getBody();

            var simple = new Ext.FormPanel({
                labelAlign: 'right',
                frame:true,
                bodyStyle:'padding:5px 5px 0',
                width: 600,
                title: 'Cadastro Previsão',
                standardSubmit: true,

                items: [{
                	xtype: 'hidden',
                    id: 'submitted',
                    name: 'submitted',
                    value: '1'
                },{
                    xtype: 'hidden',
                    id: 'id',
                    name: 'id',
                    value: id
                },{
                    id:'tabela', 
                    layout:'table',
                    layoutConfig: {
                        columns: 2
                    },
                    items:[{
                        layout: 'form',
                        items: [{
                            width: 150,
                            xtype:'datefield',
                            fieldLabel: 'Data Previsão',
                            name: 'DATA',
                            value: data,
                            allowBlank: false
                        }]
                    },{
                        layout: 'form',
                        items: [
                        ]
                    }]
                }],
                
                buttons: [{
                    text: 'Adicionar',
                    disabled: <?php echo $disabled ?>,
                    handler: function() {
                        simple.add(criarProduto());
                        simple.doLayout();
                    }
                },{
                    text: 'Salvar',
                    disabled: <?php echo $disabled ?>,
                    handler: function() {
                        simple.getForm().getEl().dom.action = 'edit.php';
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
            
            function criarProduto(codigo, quantidade) {
            	var table = new Ext.Panel({
            	    layout:'table',
            	    layoutConfig: {
            	        columns: 3
            	    },
            	    items: [{
                        layout: 'form',
                        items: [{
                            width: 150,
                            xtype:'textfield',
                            fieldLabel: 'Código Produto',
                            name: 'codigo[]',
                            value: codigo,
                            allowBlank: false
                        }]
                    },{
                        layout: 'form',
                        items: [{
                            width: 150,
                            xtype:'textfield',
                            fieldLabel: 'Quantidade',
                            name: 'quantidade[]',
                            value: quantidade,
                            allowBlank: false
                        }]
                    },{ 
                        layout: 'form',
                        items:[ 
                            new Ext.Button({
                                text: 'Remover',
                                disabled: <?php echo $disabled ?>,
                                handler: function() {
                                    var size = simple.items.length;
                                    if(size > 4) {
                                        simple.remove(this.ownerCt.ownerCt);
                                    }
                                }
                            })
                        ]
                    }]
            	});
                return table;
            }
            <?php 
                if (is_array($codigos) && count($codigos) > 0) {
                    for($i = 0; $i < count($codigos); $i++){
                        echo "simple.add(criarProduto('$codigos[$i]', '$quantidades[$i]'))\n";
                    }
                } else if ($resultado) {
                    while($produto = mysqli_fetch_array($resultado)){
                        echo "simple.add(criarProduto('{$produto['CODIGO']}', '{$produto['QUANTIDADE']}'))\n";
                    }
                } else {
                    echo "simple.add(criarProduto());";
                }
                echo "simple.doLayout();\n";
            ?>
        });
        </script>
    </head>
    <body>
        <p><div id="newForm" style="padding:20px"></div>
    </body>
</html>
