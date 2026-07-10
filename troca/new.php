<?php
include('../cabecalho.php');
include('../include/funcoes.php');
include('perfil.php');

$postSubmitted = $_POST['submitted'] ?? null;
$postLoja = $_POST['LOJA'] ?? '';
$postData = $_POST['DATA'] ?? '';
$postCodigoOrigem = $_POST['CODIGO_ORIGEM'] ?? '';
$postCodigoDestino = $_POST['CODIGO_DESTINO'] ?? '';
$postQtdeOrigem = $_POST['QTDE_ORIGEM'] ?? '';
$postQtdeDestino = $_POST['QTDE_DESTINO'] ?? '';

if (isset($postSubmitted)) {
    if(validaDadosTroca()){
        $loja = getIdLoja($postLoja);
        
        $ID_PRODUTO_ORIGEM = getIdProduto($postCodigoOrigem);
        $ID_PRODUTO_DESTINO = getIdProduto($postCodigoDestino);
        
        $data = $postData;
        $data = substr($data, 6,9)."-".substr($data, 3,2)."-".substr($data, 0,2);
        
        $sql = "INSERT INTO TROCA (DATA, ID_LOJA, ID_PRODUTO_ORIGEM, QTDE_ORIGEM, ID_PRODUTO_DESTINO, QTDE_DESTINO, DATA_ATUALIZACAO, USUARIO)";
        $sql = $sql . " VALUES ('$data', $loja, $ID_PRODUTO_ORIGEM, {$postQtdeOrigem}, $ID_PRODUTO_DESTINO, {$postQtdeDestino}, '".date('Y-m-d')."', '$username')";
        beginTransaction();
        executeQuery($sql);

        // insere histórico
        $id = mysqli_insert_id($connection);
        $sql = "INSERT INTO TROCA_HISTORICO (ID_ORIGINAL, DATA, ID_LOJA, ID_PRODUTO_ORIGEM, QTDE_ORIGEM, ID_PRODUTO_DESTINO, QTDE_DESTINO, DATA_ATUALIZACAO, USUARIO)";
        $sql = $sql . " VALUES ($id, '$data', $loja, $ID_PRODUTO_ORIGEM, {$postQtdeOrigem}, $ID_PRODUTO_DESTINO, {$postQtdeDestino}, '".date('Y-m-d')."', '$username')";
        executeQuery($sql);
        commitTransaction();
        
        // apresenta mensagem de sucesso
        echo "<script type='text/javascript'>";
        echo "function lista() {document.location.href = 'list.php'; }";
        echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Troca salva com sucesso!',lista);});";
        echo "</script>";
    }
}
$lojaValue = $postLoja;
$lojaAllowBlank = 'false';
include('../include/lojas.php');

function validaDadosTroca() {
    global $postCodigoOrigem, $postCodigoDestino;
    $codigoEntrou = $postCodigoOrigem;
    $codigoSaiu = $postCodigoDestino;
    $erro = '';
    if(!validaCodigo($codigoEntrou)){
        $erro = $erro . "Código de Produto inexistente: $codigoEntrou<br>";
    }
    if(!validaCodigo($codigoSaiu)){
        $erro = $erro . "Código de Produto inexistente: $codigoSaiu<br>";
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
?>
<html>
    <head>
        <title>Cadastro Troca de Produto</title>
        <script type="text/javascript">
            var data = '<?php echo $postData ?>';
            var CODIGO_ORIGEM = '<?php echo $postCodigoOrigem ?>';
            var CODIGO_DESTINO = '<?php echo $postCodigoDestino ?>';
            var QTDE_ORIGEM = '<?php echo $postQtdeOrigem ?>';
            var QTDE_DESTINO = '<?php echo $postQtdeDestino ?>';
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
                title: 'Cadastro Troca de Produto',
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
                    },{
                        layout: 'form',
                        items: [{
                            width: 150,
                            xtype:'textfield',
                            fieldLabel: 'Código Entrou',
                            name: 'CODIGO_ORIGEM',
                            value: CODIGO_ORIGEM,
                            allowBlank: false
                        }]
                    },{
                        layout: 'form',
                        items: [{
                            width: 150,
                            xtype:'textfield',
                            fieldLabel: 'Qtde Entrou',
                            name: 'QTDE_ORIGEM',
                            value: QTDE_ORIGEM,
                            allowBlank: false
                        }]
                    },{
                        layout: 'form',
                        items: [{
                            width: 150,
                            xtype:'textfield',
                            fieldLabel: 'Código Saiu',
                            name: 'CODIGO_DESTINO',
                            value: CODIGO_DESTINO,
                            allowBlank: false
                        }]
                    },{
                        layout: 'form',
                        items: [{
                            width: 150,
                            xtype:'textfield',
                            fieldLabel: 'Qtde Saiu',
                            name: 'QTDE_DESTINO',
                            value: QTDE_DESTINO,
                            allowBlank: false
                        }]
                    }]
                }],
                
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
