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
$LOJA_ORIGEM_val = $_POST['LOJA_ORIGEM'] ?? '';
$LOJA_DESTINO_val = $_POST['LOJA_DESTINO'] ?? '';
$resultado = null;
$HISTORICO = '';

if ($id > 0) {
    if (isset($submitted)) {
        echo "<script type='text/javascript'>\n";
        echo "var id = '{$id}';\n";
        echo "var data = '{$data}';\n";
        echo "var LOJA_ORIGEM = '{$LOJA_ORIGEM_val}';\n";
        echo "var LOJA_DESTINO = '{$LOJA_DESTINO_val}';\n";
        echo "</script>";
        
        if(validaDados()){
            $LOJA_ORIGEM = getIdLoja($LOJA_ORIGEM_val);
            $LOJA_DESTINO = getIdLoja($LOJA_DESTINO_val);
            
            $dataFormatted = substr($data, 6,9)."-".substr($data, 3,2)."-".substr($data, 0,2);
            
            $sql = "UPDATE TRANSFERENCIA SET DATA = '$dataFormatted', ID_LOJA_ORIGEM = $LOJA_ORIGEM, ID_LOJA_DESTINO = $LOJA_DESTINO, DATA_ATUALIZACAO = '".date('Y-m-d')."', USUARIO = '$username' WHERE ID = $id";
            beginTransaction();
            executeQuery($sql);
            if(mysqli_errno($connection) == 1062) {
                rollbackTransaction();
                // apresenta mensagem de erro
                echo "<script type='text/javascript'>";
                echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Já existe uma Transferência para esta loja com esta data!');});";
                echo "</script>";
            } else {
                
                executeQuery("DELETE FROM TRANSFERENCIA_PRODUTO WHERE ID_TRANSFERENCIA = $id");
                
                // cria os registros na tabela transferencia produto
                for($i = 0; $i < count($codigos); $i++){
                    $HISTORICO = $HISTORICO . "$codigos[$i]-$quantidades[$i]";
                    if($i + 1 != count($codigos)) {
                        $HISTORICO = $HISTORICO . ", ";
                    }
                    $sql = "INSERT INTO TRANSFERENCIA_PRODUTO (ID_TRANSFERENCIA, ID_PRODUTO, QUANTIDADE, ID_LOJA_ORIGEM, ID_LOJA_DESTINO) VALUES ($id, ".getIdProduto($codigos[$i]).",$quantidades[$i], $LOJA_ORIGEM, $LOJA_DESTINO)";
                    executeQuery($sql);
                }
                
                // insere histórico
                $sql = "INSERT INTO TRANSFERENCIA_HISTORICO (ID_ORIGINAL, DATA, ID_LOJA_ORIGEM, ID_LOJA_DESTINO, DATA_ATUALIZACAO, USUARIO, PRODUTOS)";
                $sql = $sql . " VALUES ($id, '$dataFormatted', $LOJA_ORIGEM, $LOJA_DESTINO, '".date('Y-m-d')."', '$username', '$HISTORICO')";
                executeQuery($sql);
                commitTransaction();
                
                // apresenta mensagem de sucesso
                echo "<script type='text/javascript'>";
                echo "function lista() {document.location.href = 'list.php'; }";
                echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Transferência salva com sucesso!',lista);});";
                echo "</script>";
            }
        }
    } else {
        $row = mysqli_fetch_array(executeQuery("SELECT TRANSFERENCIA.*, LOJA_ORIGEM.NOME AS LOJA_ORIGEM, LOJA_DESTINO.NOME AS LOJA_DESTINO FROM TRANSFERENCIA, LOJA LOJA_ORIGEM, LOJA LOJA_DESTINO WHERE LOJA_ORIGEM.ID = TRANSFERENCIA.ID_LOJA_ORIGEM AND LOJA_DESTINO.ID = TRANSFERENCIA.ID_LOJA_DESTINO AND TRANSFERENCIA.ID = $id "));
        if ($row) {
            $data = $row['DATA'];
            $LOJA_ORIGEM_val = $row['LOJA_ORIGEM'];
            $LOJA_DESTINO_val = $row['LOJA_DESTINO'];
            $resultado = executeQuery("SELECT CODIGO, QUANTIDADE FROM TRANSFERENCIA_PRODUTO, PRODUTO WHERE PRODUTO.ID = TRANSFERENCIA_PRODUTO.ID_PRODUTO AND TRANSFERENCIA_PRODUTO.ID_TRANSFERENCIA = $id ORDER BY PRODUTO.CODIGO");
            echo "<script type='text/javascript'>\n";
            echo "var id = '{$row['ID']}';\n";
            echo "var data = '{$row['DATA']}';\n";
            echo "var LOJA_ORIGEM = '{$row['LOJA_ORIGEM']}';\n";
            echo "var LOJA_DESTINO = '{$row['LOJA_DESTINO']}';\n";
            echo "</script>";
            $disabled = verificaPermissaoEdicao($row['DATA']);
        }
    }
} else {
    echo "<script type='text/javascript'>\n";
    echo "var id = '';\n";
    echo "var data = '';\n";
    echo "var LOJA_ORIGEM = '';\n";
    echo "var LOJA_DESTINO = '';\n";
    echo "</script>";
}
$lojaValue = '';
$lojaAllowBlank = 'true';
include('../include/lojasAll.php');
?>
<html>
    <head>
        <title>Cadastro Transferência</title>
        <script type="text/javascript">
        Ext.onReady(function(){

            Ext.QuickTips.init();

            // turn on validation errors beside the field globally
            Ext.form.Field.prototype.msgTarget = 'side';

            var bd = Ext.getBody();

            var comboLojaOrigem = new Ext.form.ComboBox({
                store: lojasStore,
                typeAhead: true,
                forceSelection: true,
                triggerAction: 'all',
                fieldLabel: 'Loja Origem',
                displayField:'NOME',
                name: 'LOJA_ORIGEM',
                value: LOJA_ORIGEM,
                width: 150,
                allowBlank: false
            });
            
            var comboLojaDestino = new Ext.form.ComboBox({
                store: lojasStore,
                typeAhead: true,
                forceSelection: true,
                triggerAction: 'all',
                fieldLabel: 'Loja Destino',
                displayField:'NOME',
                name: 'LOJA_DESTINO',
                value: LOJA_DESTINO,
                width: 150,
                allowBlank: false
            });

            var simple = new Ext.FormPanel({
                labelAlign: 'right',
                frame:true,
                bodyStyle:'padding:5px 5px 0',
                width: 600,
                title: 'Cadastro Transferência',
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
                        items: []
                    },{
                        layout: 'form',
                        items: [
                            comboLojaOrigem
                        ]
                    },{
                        layout: 'form',
                        items: [
                            comboLojaDestino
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
