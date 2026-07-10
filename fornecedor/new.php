<?php
include('../cabecalho.php');
include('perfil.php');

if (isset($_POST['submitted'])) {
    $nome = $_POST['nome'] ?? '';
    $ordem = $_POST['ordem'] ?? '';
    $sql = "INSERT INTO FORNECEDOR (NOME, ORDEM) VALUES('{$nome}', '{$ordem}')";
    executeQuery($sql);
    echo "<script type='text/javascript'>";
    echo "function lista() {document.location.href = 'list.php'; }";
    echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Fornecedor salvo com sucesso!',lista);});";
    echo "</script>";
}
?>
<html>
    <head>
        <title>Cadastro Fornecedor</title>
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
                title: 'Cadastro Fornecedor',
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
                    fieldLabel: 'Nome',
                    name: 'nome',
                    allowBlank:false
                },{
                    fieldLabel: 'Ordem',
                    name: 'ordem',
                    allowBlank:false
                }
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
            simple.render('fornecedorForm');
        });
        </script>
    </head>
    <body>
        <p><div id="fornecedorForm" style="padding:20px"></div>
    </body>
</html>