<?php
include('../cabecalho.php');
include('perfil.php');

$id = (int) ($_POST['id'] ?? 0);

beginTransaction();
executeQuery("DELETE FROM MOVIMENTO_PRODUTO WHERE ID_MOVIMENTO = $id") ;
executeQuery("DELETE FROM MOVIMENTO WHERE ID = $id") ;
commitTransaction();
echo "<script type='text/javascript'>";
if(mysqli_errno($connection) == 0) {
    echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Movimento removido com sucesso!', lista);});";
} else {
    echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Movimento não pôde ser removido!!', lista);});";
}
echo "function lista() {document.location.href = 'list.php'; }";
echo "</script>";
