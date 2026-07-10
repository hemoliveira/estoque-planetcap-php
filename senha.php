<?php
include('cabecalho.php');

if (isset($_POST['submitted'])) {
    $pwd1 = $_POST['PASSWORD1'] ?? '';
    $pwd2 = $_POST['PASSWORD2'] ?? '';
    if($pwd1 !== $pwd2) {
        echo "<script type='text/javascript'>";
        echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Senha inválida, os dois campos devem possuir a mesma senha!');});";
        echo "</script>";
    } else {
        if(strlen($pwd1) < 5) {
            echo "<script type='text/javascript'>";
            echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Senha inválida, a senha deve possuir no mínimo 5 caracteres!');});";
            echo "</script>";
        } else {
            global $connection;
            $hashEscaped = mysqli_real_escape_string($connection, password_hash($pwd1, PASSWORD_DEFAULT));
            $usernameEscaped = mysqli_real_escape_string($connection, $username);
            $sql = "UPDATE USUARIO SET PASSWORD = '{$hashEscaped}' WHERE USERNAME = '$usernameEscaped'";
            executeQuery($sql);
            echo "<script type='text/javascript'>";
            echo "function lista() {document.location.href = 'index.php'; }";
            echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Senha alterada com sucesso!',lista);});";
            echo "</script>";
        }
    }
}
?>
<html>
    <head>
        <title>Alterar Senha</title>
        <script type="text/javascript">
        Ext.onReady(function(){

            Ext.QuickTips.init();

            // turn on validation errors beside the field globally
            Ext.form.Field.prototype.msgTarget = 'side';

            var bd = Ext.getBody();

            var simple = new Ext.FormPanel({
                labelWidth: 120, // label settings here cascade unless overridden
                url:'list.php',
                frame:true,
                title: 'Alterar Senha',
                bodyStyle:'padding:5px 5px 0',
                labelAlign: 'right',
                width: 350,
                defaults: {
                    width: 170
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
                    inputType: 'password',
                    fieldLabel: 'Nova Senha',
                    name: 'PASSWORD1',
                    allowBlank:false
                },{
                    inputType: 'password',
                    fieldLabel: 'Repita Nova Senha',
                    name: 'PASSWORD2',
                    allowBlank:false
                }],

                buttons: [{
                    text: 'Salvar',
                    handler: function() {
                        simple.getForm().getEl().dom.action = 'senha.php';
                        simple.getForm().getEl().dom.method = 'POST';
                        simple.getForm().submit();
                    }
                },{
                    text: 'Cancelar',
                    handler: function() {
                        document.location.href = 'index.php';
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