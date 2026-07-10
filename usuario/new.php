<?php
include('../cabecalho.php');
include('perfil.php');

$sql2 = "SELECT LOJA.ID, LOJA.NOME FROM LOJA ORDER BY LOJA.ORDEM";
$lojasNaoAssociadas = executeQuery($sql2);

if (isset($_POST['submitted'])) {
    $ESTOQUE = ($_POST['ESTOQUE'] ?? '') == 'Sim' ? 1 : 0;
    $CONTROLE_CI = ($_POST['CONTROLE_CI'] ?? '') == 'Sim' ? 1 : 0;
    $CADASTRO_CLIENTE = ($_POST['CADASTRO_CLIENTE'] ?? '') == 'Sim' ? 1 : 0;
    $username = $_POST['USERNAME'] ?? '';
    $password = $_POST['PASSWORD'] ?? '';
    $perfil = $_POST['PERFIL'] ?? '';
    
    global $connection;
    $usernameEscaped = mysqli_real_escape_string($connection, $username);
    $passwordHashEscaped = mysqli_real_escape_string($connection, password_hash($password, PASSWORD_DEFAULT));
    $perfilEscaped = mysqli_real_escape_string($connection, $perfil);

    $sql = "INSERT INTO USUARIO (USERNAME, PASSWORD, PERFIL, ESTOQUE, CONTROLE_CI, CADASTRO) VALUES('{$usernameEscaped}','{$passwordHashEscaped}','{$perfilEscaped}',$ESTOQUE,$CONTROLE_CI,$CADASTRO_CLIENTE)";
    beginTransaction();
    executeQuery($sql);

    $id = mysqli_insert_id($connection);
    $LOJAS = explode(",", $_POST['LOJAS'] ?? '');
    for($i = 0; $i < count($LOJAS); $i++){
        if($LOJAS[$i] != ''){
            $lojaId = (int)$LOJAS[$i];
            $sql = "INSERT INTO USUARIO_LOJA (ID_USUARIO, ID_LOJA) VALUES ($id, $lojaId)";
            executeQuery($sql);
        }
    }
    commitTransaction();
    
    echo "\n<script type='text/javascript'>\n";
    echo "function lista() {document.location.href = 'list.php'; }\n";
    echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Usuário salvo com sucesso!',lista);});\n";
    echo "</script>\n";
}
?>
<html>
    <head>
        <title>Cadastro Usuário</title>
        <link rel="stylesheet" type="text/css" href="/resources/css/multiselect.css" />
        <script type="text/javascript" src="/js/ItemSelector.js"></script>
        <script type="text/javascript" src="/js/MultiSelect.js"></script>
        <script type="text/javascript" src="/js/DDView.js"></script>
        <script type="text/javascript">
            var USERNAME= '';
            var PASSWORD = '';
            var PERFIL = '';
            var ESTOQUE = 'Não';
            var CONTROLE_CI = 'Não';
            var CADASTRO_CLIENTE = 'Não';
            <?php 
                echo "var lojasNaoAssociadas = [";
                while($rec = mysqli_fetch_array($lojasNaoAssociadas)){
                    echo "[{$rec['ID']},'{$rec['NOME']}'],";
                }
                echo "];\n";
            ?>
        </script>
        <script type="text/javascript">
        Ext.onReady(function(){

            Ext.QuickTips.init();

            // turn on validation errors beside the field globally
            Ext.form.Field.prototype.msgTarget = 'side';

            var comboCadastroCliente = new Ext.form.ComboBox({
                store: [['Sim','Sim'],['Não','Não']],
                typeAhead: true,
                forceSelection: true,
                triggerAction: 'all',
                fieldLabel: 'Acessa Cadastro de Clientes',
                name: 'CADASTRO_CLIENTE',
                value: CADASTRO_CLIENTE,
                allowBlank:false
            });
            
            var comboEstoque = new Ext.form.ComboBox({
                store: [['Sim','Sim'],['Não','Não']],
                typeAhead: true,
                forceSelection: true,
                triggerAction: 'all',
                fieldLabel: 'Acessa Estoque',
                name: 'ESTOQUE',
                value: ESTOQUE,
                allowBlank:false
            });

            var comboControleCI = new Ext.form.ComboBox({
                store: [['Sim','Sim'],['Não','Não']],
                typeAhead: true,
                forceSelection: true,
                triggerAction: 'all',
                fieldLabel: 'Acessa Controle CI',
                name: 'CONTROLE_CI',
                value: CONTROLE_CI,
                allowBlank:false
            });
            
            var comboPerfil = new Ext.form.ComboBox({
                store: [['LOJA','LOJA'],['GERENTE','GERENTE'],['SUPERVISOR','SUPERVISOR'],['ADMINISTRADOR','ADMINISTRADOR']],
                typeAhead: true,
                forceSelection: true,
                triggerAction: 'all',
                fieldLabel: 'Perfil',
                name: 'PERFIL',
                value: PERFIL,
                allowBlank:false
            });
            
            var bd = Ext.getBody();

            var simple = new Ext.FormPanel({
                labelWidth: 170, // label settings here cascade unless overridden
                labelAlign: 'right',
                url:'list.php',
                frame:true,
                title: 'Cadastro Usuário',
                bodyStyle:'padding:5px 5px 0',
                width: 450,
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
                    fieldLabel: 'Usuário',
                    name: 'USERNAME',
                    value: USERNAME,
                    allowBlank:false
                },{
                    fieldLabel: 'Senha',
                    name: 'PASSWORD',
                    value: PASSWORD,
                    allowBlank:false
                },
                    comboPerfil, comboEstoque, comboControleCI, comboCadastroCliente,
                {
                    xtype:"itemselector",
                    name:"LOJAS",
                    fieldLabel:"Acesso às Lojas",
                    dataFields:["ID", "NOME"],
                    msWidth:100,
                    msHeight:150,
                    valueField:"ID",
                    displayField:"NOME",
                    imagePath:"/resources/images/",
                    toLegend:"Selecionadas",
                    fromLegend:"Disponíveis",
                    toData:[],
                    fromData:lojasNaoAssociadas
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
            simple.render('costureiraForm');
        });
        </script>
    </head>
    <body>
        <p><div id="costureiraForm" style="padding:20px"></div>
    </body>
</html>