<?php
include('../cabecalho.php');
include('../include/funcoes.php');
include('perfil.php');

$postSubmitted = $_POST['submitted'] ?? null;
$postLoja = $_POST['LOJA'] ?? '';
$postData = $_POST['DATA'] ?? '';
$codigos = $_POST['codigo'] ?? [];
$quantidades = $_POST['quantidade'] ?? [];

if (isset($postSubmitted)) {
    if(validaDados()){
        $loja = getIdLoja($postLoja);
        
        $data = $postData;
        $data = substr($data, 6,9)."-".substr($data, 3,2)."-".substr($data, 0,2);
        
        $sql = "INSERT INTO CONTAGEM (DATA, ID_LOJA, DATA_ATUALIZACAO, USUARIO)";
        $sql = $sql . " VALUES ('$data', $loja, '".date('Y-m-d')."', '$username')";
        beginTransaction();
        executeQuery($sql);
        if(mysqli_errno($connection) == 1062) {
            rollbackTransaction();
            // apresenta mensagem de erro
            echo "<script type='text/javascript'>";
            echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Já existe uma Contagem para esta loja com esta data!');});";
            echo "</script>";
        } else {
            
            // cria os registros na tabela CONTAGEM produto
            $id = mysqli_insert_id($connection);
            $HISTORICO = '';
            for($i = 0; $i < count($codigos); $i++){
                $HISTORICO = $HISTORICO . "$codigos[$i]-$quantidades[$i]";
                if($i + 1 != count($codigos)) {
                    $HISTORICO = $HISTORICO . ", ";
                }
                $sql = "INSERT INTO CONTAGEM_PRODUTO (ID_CONTAGEM, ID_PRODUTO, QUANTIDADE, ID_LOJA) VALUES ($id, ".getIdProduto($codigos[$i]).", $quantidades[$i], $loja)";
                executeQuery($sql);
            }

            // insere histórico
            $sql = "INSERT INTO CONTAGEM_HISTORICO (ID_ORIGINAL, DATA, ID_LOJA, DATA_ATUALIZACAO, USUARIO, PRODUTOS)";
            $sql = $sql . " VALUES ($id, '$data', $loja, '".date('Y-m-d')."', '$username', '$HISTORICO')";
            executeQuery($sql);
            commitTransaction();
            
            // apresenta mensagem de sucesso
            echo "<script type='text/javascript'>";
            echo "function lista() {document.location.href = 'list.php'; }";
            echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Contagem salva com sucesso!',lista);});";
            echo "</script>";
        }
    }
}

$lojaValue = $postLoja;
$lojaAllowBlank = 'false'; 
include('../include/lojas.php');
?>
<html>
    <head>
        <title>Cadastro de Contagem de Estoque</title>
        <script type="text/javascript">
            var data = '<?php echo $postData ?>';
        </script>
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
                title: 'Cadastro de Contagem de Estoque',
                standardSubmit: true,

                items: [{
                	xtype: 'hidden',
                    id: 'submitted',
                    name: 'submitted',
                    value: '1'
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
                            fieldLabel: 'Data Contagem',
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
                    handler: function() {
                        simple.add(criarProduto());
                        simple.doLayout();
                    }
                },{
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
                            fieldLabel: 'Diferença',
                            name: 'quantidade[]',
                            value: quantidade,
                            allowBlank: false
                        }]
                    },{ 
                        layout: 'form',
                        items:[ 
                            new Ext.Button({
                                text: 'Remover',
                                handler: function() {
                                    var size = simple.items.length;
                                    if(size > 3) {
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
