<?php
include('../cabecalho.php');
include('../include/funcoes.php');
include('perfil.php');

$id = (int) ($_POST['id'] ?? 0);
$submitted = $_POST['submitted'] ?? null;
$lojaValue = $_POST['LOJA'] ?? '';
$disabled = 'false';
$data = $_POST['DATA'] ?? '';
$codigos = $_POST['codigo'] ?? [];
$quantidades = $_POST['quantidade'] ?? [];
$resultado = null;
$HISTORICO = '';
$row = null;

if ($id > 0) {
    if (isset($submitted)) {
        echo "<script type='text/javascript'>\n";
        echo "var id = '{$id}';\n";
        echo "var data = '{$data}';\n";
        echo "</script>";
        
        if(validaDados()){
            $loja = getIdLoja($lojaValue);
            $dataFormatted = substr($data, 6,9)."-".substr($data, 3,2)."-".substr($data, 0,2);
            
            $sql = "UPDATE DANIFICADO SET DATA = '$dataFormatted', ID_LOJA = $loja, DATA_ATUALIZACAO = '".date('Y-m-d')."', USUARIO = '$username' WHERE ID = $id";
            beginTransaction();
            executeQuery($sql);
            if(mysqli_errno($connection) == 1062) {
                rollbackTransaction();
                // apresenta mensagem de erro
                echo "<script type='text/javascript'>";
                echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Já existe um registro para esta loja com esta data!');});";
                echo "</script>";
            } else {
                
                executeQuery("DELETE FROM DANIFICADO_PRODUTO WHERE ID_DANIFICADO = $id");
                
                for($i = 0; $i < count($codigos); $i++){
                    $HISTORICO = $HISTORICO . "$codigos[$i]-$quantidades[$i]";
                    if($i + 1 != count($codigos)) {
                        $HISTORICO = $HISTORICO . ", ";
                    }
                    $sql = "INSERT INTO DANIFICADO_PRODUTO (ID_DANIFICADO, ID_PRODUTO, QUANTIDADE, ID_LOJA) VALUES ($id, ".getIdProduto($codigos[$i]).",$quantidades[$i], $loja)";
                    executeQuery($sql);
                }
                
                // insere histórico
                $sql = "INSERT INTO DANIFICADO_HISTORICO (ID_ORIGINAL, DATA, ID_LOJA, DATA_ATUALIZACAO, USUARIO, PRODUTOS)";
                $sql = $sql . " VALUES ($id, '$dataFormatted', $loja, '".date('Y-m-d')."', '$username', '$HISTORICO')";
                executeQuery($sql);
                commitTransaction();
                
                // apresenta mensagem de sucesso
                echo "<script type='text/javascript'>";
                echo "function lista() {document.location.href = 'list.php'; }";
                echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Registro salvo com sucesso!',lista);});";
                echo "</script>";
            }
        }
    } else {
        $row = mysqli_fetch_array(executeQuery("SELECT DANIFICADO.*, LOJA.NOME AS LOJA FROM DANIFICADO, LOJA WHERE LOJA.ID = DANIFICADO.ID_LOJA AND DANIFICADO.ID = $id "));
        if ($row) {
            $resultado = executeQuery("SELECT CODIGO, QUANTIDADE FROM DANIFICADO_PRODUTO, PRODUTO WHERE PRODUTO.ID = DANIFICADO_PRODUTO.ID_PRODUTO AND DANIFICADO_PRODUTO.ID_DANIFICADO = $id ORDER BY PRODUTO.CODIGO");
            $lojaValue = $row['LOJA'];
            $data = $row['DATA'];
            echo "<script type='text/javascript'>\n";
            echo "var id = '{$row['ID']}';\n";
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
$lojaAllowBlank = 'false';
include('../include/lojas.php');
?>
<html>
    <head>
        <title>Cadastro Produtos Danificados</title>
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
                title: 'Cadastro Produtos Danificados',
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
                            fieldLabel: 'Data',
                            name: 'DATA',
                            value: data,
                            allowBlank: false
                        }]
                    },{
                        layout: 'form',
                        items: [
                            comboLojas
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
