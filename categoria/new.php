<?php
include('../cabecalho.php');
include('perfil.php');

$nome = $_POST['nome'] ?? '';

if (isset($_POST['submitted'])) {
    $sql = "INSERT INTO CATEGORIA (NOME) VALUES('{$nome}')";
    executeQuery($sql);
    if(mysqli_errno($connection) == 1062){
        echo "<script type='text/javascript'>";
        echo "Ext.onReady(function(){Ext.Msg.alert('Erro', 'Categoria já existe!');});";
        echo "</script>";
    } else {
        echo "<script type='text/javascript'>";
        echo "function lista() {document.location.href = 'list.php'; }";
        echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Categoria salva com sucesso!',lista);});";
        echo "</script>";
    }
}
?>
<html>
    <head>
        <title>Cadastro Categoria</title>
        <script type="text/javascript">
        var nome = '<?php echo $nome ?>';
        Ext.onReady(function(){

            Ext.QuickTips.init();

            // turn on validation errors beside the field globally
            Ext.form.Field.prototype.msgTarget = 'side';

            var bd = Ext.getBody();

            var simple = new Ext.FormPanel({
                labelWidth: 75, // label settings here cascade unless overridden
                url:'list.php',
                frame:true,
                title: 'Cadastro Categoria',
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
                    allowBlank:false,
                    value: nome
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
            simple.render('form');
        });
        </script>
    </head>
    <body>
        <p><div id="form" style="padding:20px"></div>
    </body>
</html>