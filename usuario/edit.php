<?php
include('../cabecalho.php');
include('perfil.php');

$id = (int) ($_POST['id'] ?? 0);
$submitted = $_POST['submitted'] ?? null;
$row = null;
$lojasAssociadas = null;
$lojasNaoAssociadas = null;

if ($id > 0) {
    if (isset($submitted)) {
        $ESTOQUE = ($_POST['ESTOQUE'] ?? '') == 'Sim' ? 1 : 0;
        $CONTROLE_CI = ($_POST['CONTROLE_CI'] ?? '') == 'Sim' ? 1 : 0;
        $CADASTRO = ($_POST['CADASTRO'] ?? '') == 'Sim' ? 1 : 0;
        $username = $_POST['USERNAME'] ?? '';
        $password = $_POST['PASSWORD'] ?? '';
        $perfil = $_POST['PERFIL'] ?? '';
        
        global $connection;
        $usernameEscaped = mysqli_real_escape_string($connection, $username);
        $perfilEscaped = mysqli_real_escape_string($connection, $perfil);

        $sql = "UPDATE USUARIO SET USERNAME = '{$usernameEscaped}'";
        if ($password !== '') {
            $passwordHashEscaped = mysqli_real_escape_string($connection, password_hash($password, PASSWORD_DEFAULT));
            $sql = $sql . ", PASSWORD = '{$passwordHashEscaped}'";
        }
        $sql = $sql . " , PERFIL = '{$perfilEscaped}', ESTOQUE = $ESTOQUE, CONTROLE_CI = $CONTROLE_CI, CADASTRO = $CADASTRO";
        $sql = $sql . " WHERE ID_USUARIO = $id";
        beginTransaction();
        executeQuery($sql);
        
        executeQuery("DELETE FROM USUARIO_LOJA WHERE ID_USUARIO = $id");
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
        echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Usuário atualizado com sucesso!',lista);});\n";
        echo "</script>\n";
    }
    $row = mysqli_fetch_array(executeQuery("SELECT * FROM USUARIO WHERE ID_USUARIO = $id"));
    
    $sql1 = "SELECT LOJA.ID, LOJA.NOME FROM LOJA, USUARIO_LOJA WHERE LOJA.ID = USUARIO_LOJA.ID_LOJA AND USUARIO_LOJA.ID_USUARIO = $id ORDER BY LOJA.ORDEM";
    $lojasAssociadas = executeQuery($sql1);

    $sql2 = "SELECT LOJA.ID, LOJA.NOME FROM LOJA WHERE ID NOT IN (SELECT LOJA.ID FROM LOJA, USUARIO_LOJA WHERE LOJA.ID = USUARIO_LOJA.ID_LOJA AND USUARIO_LOJA.ID_USUARIO = $id) ORDER BY LOJA.ORDEM";
    $lojasNaoAssociadas = executeQuery($sql2);
}
?>
<html>
    <head>
        <title>Cadastro Usuário</title>
        <script type="text/javascript">
            var ID = '<?php echo $row['ID_USUARIO'] ?? '' ?>';
            var USERNAME= '<?php echo $row['USERNAME'] ?? '' ?>';
            var PASSWORD = '';
            var PERFIL = '<?php echo $row['PERFIL'] ?? '' ?>';
            var ESTOQUE = '<?php echo ($row['ESTOQUE'] ?? 0) == 1 ? 'Sim' : 'Não' ?>';
            var CONTROLE_CI = '<?php echo ($row['CONTROLE_CI'] ?? 0) == 1 ? 'Sim' : 'Não' ?>';
            var CADASTRO = '<?php echo ($row['CADASTRO'] ?? 0) == 1 ? 'Sim' : 'Não' ?>';
<?php 
                echo "var lojasAssociadas = [";
                $size = $lojasAssociadas ? mysqli_num_rows($lojasAssociadas) : 0;
                for($i = 0; $i < $size; $i++){
                    $rec = mysqli_fetch_array($lojasAssociadas);
                    echo "[{$rec['ID']},'{$rec['NOME']}']";
                    if($i + 1 != $size){
                        echo ",";
                    }
                }
                echo "];\n";
                echo "var lojasNaoAssociadas = [";
                $size = $lojasNaoAssociadas ? mysqli_num_rows($lojasNaoAssociadas) : 0;
                for($i = 0; $i < $size; $i++){
                    $rec = mysqli_fetch_array($lojasNaoAssociadas);
                    echo "[{$rec['ID']},'{$rec['NOME']}']";
                    if($i + 1 != $size){
                        echo ",";
                    }
                }
                echo "];\n";
            ?>
        </script>
        <link rel="stylesheet" type="text/css" href="/resources/css/multiselect.css" />
        <script type="text/javascript" src="/js/ItemSelector.js"></script>
        <script type="text/javascript" src="/js/MultiSelect.js"></script>
        <script type="text/javascript" src="/js/DDView.js"></script>
        <script type="text/javascript">
        Ext.onReady(function(){

            Ext.QuickTips.init();

            // turn on validation errors beside the field globally
            Ext.form.Field.prototype.msgTarget = 'side';

            var bd = Ext.getBody();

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
            
            var comboCadastroCliente = new Ext.form.ComboBox({
                store: [['Sim','Sim'],['Não','Não']],
                typeAhead: true,
                forceSelection: true,
                triggerAction: 'all',
                fieldLabel: 'Acessa Cadastro de Clientes',
                name: 'CADASTRO',
                value: CADASTRO,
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
                    inputType: 'hidden',
                    id: 'id',
                    name: 'id',
                    value: ID
                },{
                    fieldLabel: 'Usuário',
                    name: 'USERNAME',
                    value: USERNAME,
                    allowBlank:false
                },{
                    fieldLabel: 'Nova Senha',
                    name: 'PASSWORD',
                    value: PASSWORD,
                    emptyText: 'Deixe em branco para manter a senha atual',
                    allowBlank:true
                },
                    comboPerfil, comboControleCI, comboEstoque, comboCadastroCliente,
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
                    toData:lojasAssociadas,
                    fromData:lojasNaoAssociadas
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
            simple.render('costureiraForm');
        });
        </script>
    </head>
    <body>
        <p><div id="costureiraForm" style="padding:20px"></div>
    </body>
</html>
