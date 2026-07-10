<?php
include('../cabecalho.php');
include('perfil.php');

$id = (int) ($_POST['id'] ?? 0);
$submitted = $_POST['submitted'] ?? null;
$row = null;

if ($id > 0) {
    if (isset($submitted)) {
        $nome = $_POST['nome'] ?? '';
        $ordem = $_POST['ordem'] ?? '';
        executeQuery("UPDATE FORNECEDOR SET NOME = '{$nome}', ORDEM = '{$ordem}' WHERE ID = '$id'");
        echo "<script type='text/javascript'>";
        echo "function lista() {document.location.href = 'list.php'; }";
        echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Fornecedor atualizado com sucesso!',lista);});";
        echo "</script>";
    }
    $result = executeQuery("SELECT * FROM FORNECEDOR WHERE ID = $id");
    $row = mysqli_fetch_array($result);
}
?>
<html>
    <head>
        <title>Cadastro Fornecedor</title>
        <script type="text/javascript">
            var id = '<?php echo $row['ID'] ?? '' ?>';
            var nome = '<?php echo $row['NOME'] ?? '' ?>';
            var ordem = '<?php echo $row['ORDEM'] ?? '' ?>';
        </script>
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
                    inputType: 'hidden',
                    id: 'id',
                    name: 'id',
                    value: id
                },{
                    fieldLabel: 'Nome',
                    name: 'nome',
                    value: nome,
                    allowBlank:false
                },{
                    fieldLabel: 'Ordem',
                    name: 'ordem',
                    value: ordem,
                    allowBlank:false
                }
                ],

                buttons: [{
                    text: 'Salvar',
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
            simple.render('fornecedorForm');
        });
        </script>
    </head>
    <body>
        <p><div id="fornecedorForm" style="padding:20px"></div>
    </body>
</html>
