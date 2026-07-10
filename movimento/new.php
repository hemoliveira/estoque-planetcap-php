<?php
include('../cabecalho.php');
include('../include/funcoes.php');
include('perfil.php');

$postSubmitted = $_POST['submitted'] ?? null;
$postLoja = $_POST['LOJA'] ?? '';
$postData = $_POST['DATA'] ?? '';
$codigos = $_POST['codigo'] ?? [];
$quantidades = $_POST['quantidade'] ?? [];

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

if (isset($postSubmitted)) {
    if(validaDados()){
        $loja = getIdLoja($postLoja);
        
        $data = $postData;
        $data = substr($data, 6,9)."-".substr($data, 3,2)."-".substr($data, 0,2);
        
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
        
        $sql = "INSERT INTO MOVIMENTO (DATA, ID_LOJA, DATA_ATUALIZACAO, USUARIO, MOVIMENTO_TOTAL, PLANOS, CRIACOES, ACESSORIOS, COSTURAS,
        						   MODA_PRAIA, VISA_CREDITO, VISA_DEBITO, MASTER_CREDITO, MASTER_DEBITO, DEPOSITO_DINHEIRO, DEPOSITO_CHEQUE, AMEX_CREDITO, HIPERCARD_CREDITO,
        						   QTDE_BONES_BORDADOS, QTDE_BONES_LISOS, DESPESAS, OBSERVACOES)";
        $sql = $sql . " VALUES ('$data', $loja, '".date('Y-m-d')."', '$username', $MOVIMENTO_TOTAL, $PLANOS, $CRIACOES, $ACESSORIOS, $COSTURAS,
        					    $MODA_PRAIA, $VISA_CREDITO, $VISA_DEBITO, $MASTER_CREDITO, $MASTER_DEBITO, $DEPOSITO_DINHEIRO, $DEPOSITO_CHEQUE, $AMEX_CREDITO, $HIPERCARD_CREDITO,
        					    $QTDE_BONES_BORDADOS, $QTDE_BONES_LISOS, '$DESPESAS', '$OBSERVACOES')";
        beginTransaction();
        executeQuery($sql);
        if(mysqli_errno($connection) == 1062) {
            rollbackTransaction();
            // apresenta mensagem de erro
            echo "<script type='text/javascript'>";
            echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Já existe um Movimento para esta loja com esta data!');});";
            echo "</script>";
        } else {
            
            // cria os registros na tabela movimento produto
            $id = mysqli_insert_id($connection);
            $HISTORICO = '';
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
            $sql = $sql . " VALUES ($id, '$data', $loja, '".date('Y-m-d')."', '$username', '$HISTORICO')";
            executeQuery($sql);
            commitTransaction();
            
            // apresenta mensagem de sucesso
            echo "<script type='text/javascript'>";
            echo "function lista() {document.location.href = 'list.php'; }";
            echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Movimento salvo com sucesso!',lista);});";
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
        <title>Cadastro Movimento</title>
        <script type="text/javascript">
var dataMovimento = "<?php echo $postData ?>";
            var MOVIMENTO_TOTAL = "<?php echo $postMovTotal ?>";
            var PLANOS = "<?php echo $postPlanos ?>";
            var CRIACOES = "<?php echo $postCriacoes ?>";
            var ACESSORIOS = "<?php echo $postAcessorios ?>";
            var COSTURAS = "<?php echo $postCosturas ?>";
            var MODA_PRAIA = "<?php echo $postModaPraia ?>";
            var VISA_CREDITO = "<?php echo $postVisaCredito ?>";
            var VISA_DEBITO = "<?php echo $postVisaDebito ?>";
            var MASTER_CREDITO = "<?php echo $postMasterCredito ?>";
            var MASTER_DEBITO = "<?php echo $postMasterDebito ?>";
            var AMEX_CREDITO = "<?php echo $postAmexCredito ?>";
            var HIPERCARD_CREDITO = "<?php echo $postHipercardCredito ?>";
            var DEPOSITO_DINHEIRO = "<?php echo $postDepositoDinheiro ?>";
            var DEPOSITO_CHEQUE = "<?php echo $postDepositoCheque ?>";
            var QTDE_BONES_BORDADOS = "<?php echo $postQtdeBonesBordados ?>";
            var QTDE_BONES_LISOS = "<?php echo $postQtdeBonesLisos ?>";
            var DESPESAS = "<?php echo str_replace('"', '\\"', str_replace(array("\r", "\n"), array("", "\\n"), $postDespesas)) ?>";
            var OBSERVACOES = "<?php echo str_replace('"', '\\"', str_replace(array("\r", "\n"), array("", "\\n"), $postObservacoes)) ?>";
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
                    layout:'table',
                    layoutConfig: {
                        columns: 2
                    }, items:[{
                        layout: 'form',
                        items: [{
                            width: 150,
                            xtype:'datefield',
                            fieldLabel: 'Data Movimento',
                            name: 'DATA',
                            value: dataMovimento,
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
