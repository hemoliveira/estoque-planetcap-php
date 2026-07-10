<?php
include('../cabecalho.php');
include('../include/funcoes.php');
include('perfil.php');

$id = (int) ($_POST['id'] ?? 0);
$submitted = $_POST['submitted'] ?? null;
$lojaValue = $_POST['LOJA'] ?? '';
$disabled = 'false';

// Default values for template rendering
$dataValue = '';
$codigoOrigem = '';
$qtdeOrigem = '';
$codigoDestino = '';
$qtdeDestino = '';

if ($id > 0) {
    if (isset($submitted)) {
        $dataValue = $_POST['DATA'] ?? '';
        $codigoOrigem = $_POST['CODIGO_ORIGEM'] ?? '';
        $qtdeOrigem = $_POST['QTDE_ORIGEM'] ?? '';
        $codigoDestino = $_POST['CODIGO_DESTINO'] ?? '';
        $qtdeDestino = $_POST['QTDE_DESTINO'] ?? '';

        echo "<script type='text/javascript'>\n";
        echo "var id = '{$id}';\n";
        echo "var data = '{$dataValue}';\n";
        echo "var CODIGO_ORIGEM = '{$codigoOrigem}';\n";
        echo "var QTDE_ORIGEM = '{$qtdeOrigem}';\n";
        echo "var CODIGO_DESTINO = '{$codigoDestino}';\n";
        echo "var QTDE_DESTINO = '{$qtdeDestino}';\n";
        echo "</script>";
        
        if(validaDadosTroca()){
            $loja = getIdLoja($lojaValue);
            
            $ID_PRODUTO_ORIGEM = getIdProduto($codigoOrigem);
            $ID_PRODUTO_DESTINO = getIdProduto($codigoDestino);
            
            $data = $dataValue;
            $data = substr($data, 6,9)."-".substr($data, 3,2)."-".substr($data, 0,2);
            
            $sql = "UPDATE TROCA SET DATA = '$data', ID_LOJA = $loja, ID_PRODUTO_ORIGEM = $ID_PRODUTO_ORIGEM, QTDE_ORIGEM = {$qtdeOrigem}, ID_PRODUTO_DESTINO = $ID_PRODUTO_DESTINO, QTDE_DESTINO = {$qtdeDestino} , DATA_ATUALIZACAO = '".date('Y-m-d')."', USUARIO = '$username' WHERE ID = $id";
            beginTransaction();
            executeQuery($sql);

            // insere histórico
            $sql = "INSERT INTO TROCA_HISTORICO (ID_ORIGINAL, DATA, ID_LOJA, ID_PRODUTO_ORIGEM, QTDE_ORIGEM, ID_PRODUTO_DESTINO, QTDE_DESTINO, DATA_ATUALIZACAO, USUARIO)";
            $sql = $sql . " VALUES ($id, '$data', $loja, $ID_PRODUTO_ORIGEM, {$qtdeOrigem}, $ID_PRODUTO_DESTINO, {$qtdeDestino}, '".date('Y-m-d')."', '$username')";
            executeQuery($sql);
            commitTransaction();

            // apresenta mensagem de sucesso
            echo "<script type='text/javascript'>";
            echo "function lista() {document.location.href = 'list.php'; }";
            echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Troca salva com sucesso!',lista);});";
            echo "</script>";
        }
    } else {
        $sql = "SELECT TROCA.ID, TROCA.DATA, ORIGEM.CODIGO AS CODIGO_ORIGEM, TROCA.QTDE_ORIGEM, DESTINO.CODIGO AS CODIGO_DESTINO, TROCA.QTDE_DESTINO, LOJA.NOME AS LOJA";
        $sql = $sql . " FROM TROCA, PRODUTO ORIGEM, PRODUTO DESTINO, LOJA";
        $sql = $sql . " WHERE TROCA.ID_PRODUTO_ORIGEM = ORIGEM.ID";
        $sql = $sql . " AND TROCA.ID_PRODUTO_DESTINO = DESTINO.ID";
        $sql = $sql . " AND TROCA.ID_LOJA = LOJA.ID AND TROCA.ID = $id";
        $row = mysqli_fetch_array(executeQuery($sql));
        if ($row) {
            $lojaValue = $row['LOJA'];
            $dataValue = $row['DATA'];
            $codigoOrigem = $row['CODIGO_ORIGEM'];
            $qtdeOrigem = $row['QTDE_ORIGEM'];
            $codigoDestino = $row['CODIGO_DESTINO'];
            $qtdeDestino = $row['QTDE_DESTINO'];
            echo "<script type='text/javascript'>\n";
            echo "var id = '{$row['ID']}';\n";
            echo "var data = '{$row['DATA']}';\n";
            echo "var CODIGO_ORIGEM = '{$row['CODIGO_ORIGEM']}';\n";
            echo "var QTDE_ORIGEM = '{$row['QTDE_ORIGEM']}';\n";
            echo "var CODIGO_DESTINO = '{$row['CODIGO_DESTINO']}';\n";
            echo "var QTDE_DESTINO = '{$row['QTDE_DESTINO']}';\n";
            echo "</script>";
            $disabled = verificaPermissaoEdicao($row['DATA']);
        }
    } 
} else {
    echo "<script type='text/javascript'>\n";
    echo "var id = '';\n";
    echo "var data = '';\n";
    echo "var CODIGO_ORIGEM = '';\n";
    echo "var QTDE_ORIGEM = '';\n";
    echo "var CODIGO_DESTINO = '';\n";
    echo "var QTDE_DESTINO = '';\n";
    echo "</script>";
}
$lojaAllowBlank = 'false';
include('../include/lojas.php');

function validaDadosTroca() {
    $codigoEntrou = $_POST['CODIGO_ORIGEM'] ?? '';
    $codigoSaiu = $_POST['CODIGO_DESTINO'] ?? '';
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
        });
        </script>
    </head>
    <body>
        <p><div id="newForm" style="padding:20px"></div>
    </body>
</html>
