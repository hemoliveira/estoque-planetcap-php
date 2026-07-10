<?php
include('../cabecalho.php');
include('perfil.php');

$id = (int) ($_POST['id'] ?? 0);

executeQuery("DELETE FROM USUARIO WHERE ID_USUARIO = {$id}");

echo "\n<script type='text/javascript'>\n";
global $connection;
if(mysqli_errno($connection) == 0) {
    echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Usuário removido com sucesso!', lista);});\n";
} else {
    echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Usuário não pôde ser removido!', lista);});\n";
}
echo "function lista() {document.location.href = 'list.php'; }\n";
echo "</script>\n";
