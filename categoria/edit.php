<?php
include('../cabecalho.php');
include('perfil.php');

$id = (int) ($_POST['id'] ?? 0);
$submitted = $_POST['submitted'] ?? null;
$row = null;

if ($id > 0) {
    if (isset($submitted)) {
        foreach($_POST AS $key => $value) { $_POST[$key] = mysqli_real_escape_string($connection, $value); }
        $nome = $_POST['nome'] ?? '';
        $sql = "UPDATE CATEGORIA SET  NOME = '{$nome}' WHERE ID = '$id'";
        executeQuery($sql);
        if(mysqli_errno($connection) == 1062){
            echo "<script type='text/javascript'>";
            echo "Ext.onReady(function(){Ext.Msg.alert('Erro', 'Categoria já existe!');});";
            echo "</script>";
        } else {
            echo "<script type='text/javascript'>";
            echo "function lista() {document.location.href = 'list.php'; }";
            echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Categoria atualizada com sucesso!',lista);});";
            echo "</script>";
        }
    }
    $row = mysqli_fetch_array(executeQuery("SELECT * FROM CATEGORIA WHERE ID = $id"));
}
?>
<html>
    <head>
        <title>Cadastro Categoria</title>
        <script type="text/javascript">
            var id = '<?php echo $row['ID'] ?? '' ?>';
            var nome = '<?php echo $row['NOME'] ?? '' ?>';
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
                    inputType: 'hidden',
                    id: 'id',
                    name: 'id',
                    value: id
                },{
                    fieldLabel: 'Nome',
                    name: 'nome',
                    value: nome,
                    allowBlank:false
                }],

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
            simple.render('form');
        });
        </script>
    </head>
    <body>
        <p><div id="form" style="padding:20px"></div>
    </body>
</html>
