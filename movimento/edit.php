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

$postMovTotal = $_POST['MOVIMENTO_TOTAL'] ?? '';
$postPlanos = $_POST['PLANOS'] ?? '';
$postCriacoes = $_POST['CRIACOES'] ?? '';
$postAcessorios = $_POST['ACESSORIOS'] ?? '';
$postCosturas = $_POST['COSTURAS'] ?? '';
$postModaPraia = $_POST['MODA_PRAIA'] ?? '';
$postVisaCredito = $_POST['VISA_CREDITO'] ?? '';
$postVisaDebito = $_POST['VISA_DEBITO'] ?? '';
$postMasterCredito = $_POST['MASTER_CREDITO'] ?? '';
$postMasterDebito = $_POST['MASTER_DEBITO'] ?? '';
$postAmexCredito = $_POST['AMEX_CREDITO'] ?? '';
$postHipercardCredito = $_POST['HIPERCARD_CREDITO'] ?? '';
$postDepositoDinheiro = $_POST['DEPOSITO_DINHEIRO'] ?? '';
$postDepositoCheque = $_POST['DEPOSITO_CHEQUE'] ?? '';
$postQtdeBonesBordados = $_POST['QTDE_BONES_BORDADOS'] ?? '';
$postQtdeBonesLisos = $_POST['QTDE_BONES_LISOS'] ?? '';
$postDespesas = $_POST['DESPESAS'] ?? '';
$postObservacoes = $_POST['OBSERVACOES'] ?? '';

if ($id > 0) {
    if (isset($submitted)) {
        echo "<script type='text/javascript'>\n";
        echo "var id = '{$id}';\n";
        echo "var data = '{$data}';\n";
        echo "var MOVIMENTO_TOTAL = '{$postMovTotal}';\n";
        echo "var PLANOS = '{$postPlanos}';\n";
        echo "var CRIACOES = '{$postCriacoes}';\n";
        echo "var ACESSORIOS = '{$postAcessorios}';\n";
        echo "var COSTURAS = '{$postCosturas}';\n";
        echo "var MODA_PRAIA = '{$postModaPraia}';\n";
        echo "var VISA_CREDITO = '{$postVisaCredito}';\n";
        echo "var VISA_DEBITO = '{$postVisaDebito}';\n";
        echo "var MASTER_CREDITO = '{$postMasterCredito}';\n";
        echo "var MASTER_DEBITO = '{$postMasterDebito}';\n";
        echo "var DEPOSITO_DINHEIRO = '{$postDepositoDinheiro}';\n";
        echo "var DEPOSITO_CHEQUE = '{$postDepositoCheque}';\n";
        echo "var AMEX_CHEQUE = '{$postAmexCredito}';\n";
        echo "var HIPERCARD_CHEQUE = '{$postHipercardCredito}';\n";
        echo "var QTDE_BONES_BORDADOS = '{$postQtdeBonesBordados}';\n";
        echo "var QTDE_BONES_LISOS = '{$postQtdeBonesLisos}';\n";
        echo "var DESPESAS = \"".str_replace('"', '\\"', str_replace(array("\r", "\n"), array("", "\\n"), $postDespesas))."\";\n";
        echo "var OBSERVACOES = \"".str_replace('"', '\\"', str_replace(array("\r", "\n"), array("", "\\n"), $postObservacoes))."\";\n";
        echo "</script>";
        
        if(validaDados()){
            $loja = getIdLoja($lojaValue);
            $dataFormatted = substr($data, 6,9)."-".substr($data, 3,2)."-".substr($data, 0,2);

            $MOVIMENTO_TOTAL     = ($postMovTotal != '')     ? str_replace(",",".",str_replace(".","",$postMovTotal)):"NULL";
            $PLANOS              = ($postPlanos != '')              ? str_replace(",",".",str_replace(".","",$postPlanos)):"NULL";
            $CRIACOES            = ($postCriacoes != '')            ? str_replace(",",".",str_replace(".","",$postCriacoes)):"NULL";
            $ACESSORIOS          = ($postAcessorios != '')          ? str_replace(",",".",str_replace(".","",$postAcessorios)):"NULL";
            $COSTURAS            = ($postCosturas != '')            ? str_replace(",",".",str_replace(".","",$postCosturas)):"NULL";
            $MODA_PRAIA          = ($postModaPraia != '')          ? str_replace(",",".",str_replace(".","",$postModaPraia)):"NULL";
            $VISA_CREDITO        = ($postVisaCredito != '')        ? str_replace(",",".",str_replace(".","",$postVisaCredito)):"NULL";
            $VISA_DEBITO         = ($postVisaDebito != '')         ? str_replace(",",".",str_replace(".","",$postVisaDebito)):"NULL";
            $MASTER_CREDITO      = ($postMasterCredito != '')      ? str_replace(",",".",str_replace(".","",$postMasterCredito)):"NULL";
            $MASTER_DEBITO       = ($postMasterDebito != '')       ? str_replace(",",".",str_replace(".","",$postMasterDebito)):"NULL";
            $AMEX_CREDITO        = ($postAmexCredito != '')        ? str_replace(",",".",str_replace(".","",$postAmexCredito)):"NULL";
            $HIPERCARD_CREDITO   = ($postHipercardCredito != '')   ? str_replace(",",".",str_replace(".","",$postHipercardCredito)):"NULL";
            $DEPOSITO_DINHEIRO   = ($postDepositoDinheiro != '')   ? str_replace(",",".",str_replace(".","",$postDepositoDinheiro)):"NULL";
            $DEPOSITO_CHEQUE     = ($postDepositoCheque != '')     ? str_replace(",",".",str_replace(".","",$postDepositoCheque)):"NULL";
            $QTDE_BONES_BORDADOS = ($postQtdeBonesBordados != '') ? str_replace(",",".",$postQtdeBonesBordados):"NULL";
            $QTDE_BONES_LISOS    = ($postQtdeBonesLisos != '')    ? str_replace(",",".",$postQtdeBonesLisos):"NULL";
            $DESPESAS            = mysqli_real_escape_string($connection, str_replace("\r\n","\\r\\n",$postDespesas));
            $OBSERVACOES         = mysqli_real_escape_string($connection, str_replace("\r\n","\\r\\n",$postObservacoes));
            
            $sql = "UPDATE MOVIMENTO SET DATA = '$dataFormatted', ID_LOJA = $loja, DATA_ATUALIZACAO = '".date('Y-m-d')."', USUARIO = '$username',
					MOVIMENTO_TOTAL = $MOVIMENTO_TOTAL, PLANOS = $PLANOS, CRIACOES = $CRIACOES, ACESSORIOS = $ACESSORIOS, COSTURAS = $COSTURAS,
					MODA_PRAIA = $MODA_PRAIA, VISA_CREDITO = $VISA_CREDITO, VISA_DEBITO = $VISA_DEBITO, MASTER_CREDITO = $MASTER_CREDITO, AMEX_CREDITO = $AMEX_CREDITO, HIPERCARD_CREDITO = $HIPERCARD_CREDITO,
					MASTER_DEBITO = $MASTER_DEBITO, DEPOSITO_DINHEIRO = $DEPOSITO_DINHEIRO, DEPOSITO_CHEQUE = $DEPOSITO_CHEQUE, 
					QTDE_BONES_BORDADOS = $QTDE_BONES_BORDADOS, QTDE_BONES_LISOS = $QTDE_BONES_LISOS, DESPESAS = '$DESPESAS', OBSERVACOES = '$OBSERVACOES'
            		WHERE ID = $id";
            beginTransaction();
            executeQuery($sql);
            if(mysqli_errno($connection) == 1062) {
                rollbackTransaction();
                // apresenta mensagem de erro
                echo "<script type='text/javascript'>";
                echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Já existe um Movimento para esta loja com esta data!');});";
                echo "</script>";
            } else {
                
                executeQuery("DELETE FROM MOVIMENTO_PRODUTO WHERE ID_MOVIMENTO = $id");
                
                for($i = 0; $i < count($codigos); $i++){
                    $HISTORICO = $HISTORICO . "$codigos[$i]-$quantidades[$i]";
                    if($i + 1 != count($codigos)) {
                        $HISTORICO = $HISTORICO . ", ";
                    }
                    $sql = "INSERT INTO MOVIMENTO_PRODUTO (ID_MOVIMENTO, ID_PRODUTO, QUANTIDADE, ID_LOJA) VALUES ($id, ".getIdProduto($codigos[$i]).",$quantidades[$i], $loja)";
                    executeQuery($sql);
                }
                
                // insere histórico
                $sql = "INSERT INTO MOVIMENTO_HISTORICO (ID_ORIGINAL, DATA, ID_LOJA, DATA_ATUALIZACAO, USUARIO, PRODUTOS)";
                $sql = $sql . " VALUES ($id, '$dataFormatted', $loja, '".date('Y-m-d')."', '$username', '$HISTORICO')";
                executeQuery($sql);
                commitTransaction();
                
                // apresenta mensagem de sucesso
                echo "<script type='text/javascript'>";
                echo "function lista() {document.location.href = 'list.php'; }";
                echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Movimento salvo com sucesso!',lista);});";
                echo "</script>";
            }
        }
    } else {
        $row = mysqli_fetch_array(executeQuery("SELECT MOVIMENTO.*, LOJA.NOME AS LOJA FROM MOVIMENTO, LOJA WHERE LOJA.ID = MOVIMENTO.ID_LOJA AND MOVIMENTO.ID = $id "));
        if ($row) {
            $resultado = executeQuery("SELECT CODIGO, QUANTIDADE FROM MOVIMENTO_PRODUTO, PRODUTO WHERE PRODUTO.ID = MOVIMENTO_PRODUTO.ID_PRODUTO AND MOVIMENTO_PRODUTO.ID_MOVIMENTO = $id ORDER BY PRODUTO.CODIGO");
            $lojaValue = $row['LOJA'];
            $data = $row['DATA'];
            echo "<script type='text/javascript'>\n";
            echo "var id = '{$row['ID']}';\n";
            echo "var data = '{$row['DATA']}';\n";
            echo "var MOVIMENTO_TOTAL = '".($row['MOVIMENTO_TOTAL']!=''?number_format($row['MOVIMENTO_TOTAL'], 2, ',', '.'):"")."';\n";
            echo "var PLANOS = '".($row['PLANOS']!=''?number_format($row['PLANOS'], 2, ',', '.'):"")."';\n";
            echo "var CRIACOES = '".($row['CRIACOES']!=''?number_format($row['CRIACOES'], 2, ',', '.'):"")."';\n";
            echo "var ACESSORIOS = '".($row['ACESSORIOS']!=''?number_format($row['ACESSORIOS'], 2, ',', '.'):"")."';\n";
            echo "var COSTURAS = '".($row['COSTURAS']!=''?number_format($row['COSTURAS'], 2, ',', '.'):"")."';\n";
            echo "var MODA_PRAIA = '".($row['MODA_PRAIA']!=''?number_format($row['MODA_PRAIA'], 2, ',', '.'):"")."';\n";
            echo "var VISA_CREDITO = '".($row['VISA_CREDITO']!=''?number_format($row['VISA_CREDITO'], 2, ',', '.'):"")."';\n";
            echo "var VISA_DEBITO = '".($row['VISA_DEBITO']!=''?number_format($row['VISA_DEBITO'], 2, ',', '.'):"")."';\n";
            echo "var MASTER_CREDITO = '".($row['MASTER_CREDITO']!=''?number_format($row['MASTER_CREDITO'], 2, ',', '.'):"")."';\n";
            echo "var MASTER_DEBITO = '".($row['MASTER_DEBITO']!=''?number_format($row['MASTER_DEBITO'], 2, ',', '.'):"")."';\n";
            echo "var AMEX_CREDITO = '".($row['AMEX_CREDITO']!=''?number_format($row['AMEX_CREDITO'], 2, ',', '.'):"")."';\n";
            echo "var HIPERCARD_CREDITO = '".($row['HIPERCARD_CREDITO']!=''?number_format($row['HIPERCARD_CREDITO'], 2, ',', '.'):"")."';\n";
            echo "var DEPOSITO_DINHEIRO = '".($row['DEPOSITO_DINHEIRO']!=''?number_format($row['DEPOSITO_DINHEIRO'], 2, ',', '.'):"")."';\n";
            echo "var DEPOSITO_CHEQUE = '".($row['DEPOSITO_CHEQUE']!=''?number_format($row['DEPOSITO_CHEQUE'], 2, ',', '.'):"")."';\n";
            echo "var QTDE_BONES_BORDADOS = '{$row['QTDE_BONES_BORDADOS']}';\n";
            echo "var QTDE_BONES_LISOS = '{$row['QTDE_BONES_LISOS']}';\n";
            echo "var DESPESAS = \"".str_replace('"', '\\"', str_replace(array("\r", "\n"), array("", "\\n"), $row['DESPESAS']))."\";\n";
            echo "var OBSERVACOES = \"".str_replace('"', '\\"', str_replace(array("\r", "\n"), array("", "\\n"), $row['OBSERVACOES']))."\";\n";
            echo "</script>";
            $disabled = verificaPermissaoEdicao($row['DATA']);
        }
    }
} else {
    echo "<script type='text/javascript'>\n";
    echo "var id = '';\n";
    echo "var data = '';\n";
    echo "var MOVIMENTO_TOTAL = '';\n";
    echo "var PLANOS = '';\n";
    echo "var CRIACOES = '';\n";
    echo "var ACESSORIOS = '';\n";
    echo "var COSTURAS = '';\n";
    echo "var MODA_PRAIA = '';\n";
    echo "var VISA_CREDITO = '';\n";
    echo "var VISA_DEBITO = '';\n";
    echo "var MASTER_CREDITO = '';\n";
    echo "var MASTER_DEBITO = '';\n";
    echo "var AMEX_CREDITO = '';\n";
    echo "var HIPERCARD_CREDITO = '';\n";
    echo "var DEPOSITO_DINHEIRO = '';\n";
    echo "var DEPOSITO_CHEQUE = '';\n";
    echo "var QTDE_BONES_BORDADOS = '';\n";
    echo "var QTDE_BONES_LISOS = '';\n";
    echo "var DESPESAS = '';\n";
    echo "var OBSERVACOES = '';\n";
    echo "</script>";
}
$lojaAllowBlank = 'false';
include('../include/lojas.php');
?>
<html>
    <head>
        <title>Cadastro Movimento</title>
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
                width: 700,
                labelWidth: 150,
                title: 'Cadastro Movimento',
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
                            fieldLabel: 'Data Movimento',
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
                },{
                    layout:'table',
                    layoutConfig: {
                        columns: 2
                    }, items:[{
                        layout: 'form',
                        items: [{
                            width: 150,
                            xtype:'textfield',
                            fieldLabel: 'Movimento TOTAL - R$',
                            name: 'MOVIMENTO_TOTAL',
                            value: MOVIMENTO_TOTAL
                        }]
                    },{
                        layout: 'form',
                        items: [{
                            width: 150,
                            xtype:'textfield',
                            fieldLabel: 'Planos - R$',
                            name: 'PLANOS',
                            value: PLANOS
                        }]
                    }]
                },{
                    layout:'table',
                    layoutConfig: {
                        columns: 2
                    }, items:[{
                        layout: 'form',
                        items: [{
                            width: 150,
                            xtype:'textfield',
                            fieldLabel: 'Criações - R$',
                            name: 'CRIACOES',
                            value: CRIACOES
                        }]
                    },{
                        layout: 'form',
                        items: [{
                            width: 150,
                            xtype:'textfield',
                            fieldLabel: 'Acessórios - R$',
                            name: 'ACESSORIOS',
                            value: ACESSORIOS
                        }]
                    }]
                },{
                    layout:'table',
                    layoutConfig: {
                        columns: 2
                    }, items:[{
                        layout: 'form',
                        items: [{
                            width: 150,
                            xtype:'textfield',
                            fieldLabel: 'Costuras - R$',
                            name: 'COSTURAS',
                            value: COSTURAS
                        }]
                    },{
                        layout: 'form',
                        items: [{
                            width: 150,
                            xtype:'textfield',
                            fieldLabel: 'Moda Praia - R$',
                            name: 'MODA_PRAIA',
                            value: MODA_PRAIA
                        }]
                    }]
                },{
                    layout:'table',
                    layoutConfig: {
                        columns: 2
                    }, items:[{
                        layout: 'form',
                        items: [{
                            width: 150,
                            xtype:'textfield',
                            fieldLabel: 'VISA Crédito - R$',
                            name: 'VISA_CREDITO',
                            value: VISA_CREDITO
                        }]
                    },{
                        layout: 'form',
                        items: [{
                            width: 150,
                            xtype:'textfield',
                            fieldLabel: 'VISA Débito - R$',
                            name: 'VISA_DEBITO',
                            value: VISA_DEBITO
                        }]
                    }]
                },{
                    layout:'table',
                    layoutConfig: {
                        columns: 2
                    }, items:[{
                        layout: 'form',
                        items: [{
                            width: 150,
                            xtype:'textfield',
                            fieldLabel: 'MASTER Crédito - R$',
                            name: 'MASTER_CREDITO',
                            value: MASTER_CREDITO
                        }]
                    },{
                        layout: 'form',
                        items: [{
                            width: 150,
                            xtype:'textfield',
                            fieldLabel: 'MASTER Débito - R$',
                            name: 'MASTER_DEBITO',
                            value: MASTER_DEBITO
                        }]
                    }]
                },{
                    layout:'table',
                    layoutConfig: {
                        columns: 2
                    }, items:[{
                        layout: 'form',
                        items: [{
                            width: 150,
                            xtype:'textfield',
                            fieldLabel: 'AMEX Crédito - R$',
                            name: 'AMEX_CREDITO',
                            value: AMEX_CREDITO
                        }]
                    },{
                        layout: 'form',
                        items: [{
                            width: 150,
                            xtype:'textfield',
                            fieldLabel: 'HIPERCARD Crédito - R$',
                            name: 'HIPERCARD_CREDITO',
                            value: HIPERCARD_CREDITO
                        }]
                    }]
                },{
                    layout:'table',
                    layoutConfig: {
                        columns: 2
                    }, items:[{
                        layout: 'form',
                        items: [{
                            width: 150,
                            xtype:'textfield',
                            fieldLabel: 'Dinheiro p/Depósito - R$',
                            name: 'DEPOSITO_DINHEIRO',
                            value: DEPOSITO_DINHEIRO
                        }]
                    },{
                        layout: 'form',
                        items: [{
                            width: 150,
                            xtype:'textfield',
                            fieldLabel: 'Cheque p/Depósito - R$',
                            name: 'DEPOSITO_CHEQUE',
                            value: DEPOSITO_CHEQUE
                        }]
                    }]
                },{
                    layout:'table',
                    layoutConfig: {
                        columns: 2
                    }, items:[{
                        layout: 'form',
                        items: [{
                            width: 150,
                            xtype:'textfield',
                            fieldLabel: 'Qtde Bonés Bordados',
                            name: 'QTDE_BONES_BORDADOS',
                            value: QTDE_BONES_BORDADOS
                        }]
                    },{
                        layout: 'form',
                        items: [{
                            width: 150,
                            xtype:'textfield',
                            fieldLabel: 'Qtde Bonés Lisos',
                            name: 'QTDE_BONES_LISOS',
                            value: QTDE_BONES_LISOS
                        }]
                    }]
                },{
                    layout:'table',
                    layoutConfig: {
                        columns: 1
                    }, items:[{
                        layout: 'form',
                        items: [{
                            width: 455,
                            xtype:'textarea',
                            fieldLabel: 'Despesas',
                            name: 'DESPESAS',
                            value: DESPESAS
                        }]
                    }]
                },{
                    layout:'table',
                    layoutConfig: {
                        columns: 1
                    }, items:[{
                        layout: 'form',
                        items: [{
                            width: 455,
                            xtype:'textarea',
                            fieldLabel: 'Observações',
                            name: 'OBSERVACOES',
                            value: OBSERVACOES
                        }]
                    }]
                }],
                
                buttons: [{
                    text: 'Adicionar',
                    disabled: <?php echo $disabled?>,
                    handler: function() {
                        simple.add(criarProduto());
                        simple.doLayout();
                    }
                },{
                    text: 'Salvar',
                    disabled: <?php echo $disabled?>,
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
                        labelWidth: 150,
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
                        labelWidth: 150,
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
                                disabled: <?php echo $disabled?>,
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
