<?php
include('../cabecalho.php');
include('perfil.php');

$id = (int) ($_POST['id'] ?? 0);

beginTransaction();
executeQuery("DELETE FROM TRANSFERENCIA_PRODUTO WHERE ID_TRANSFERENCIA = $id") ;
executeQuery("DELETE FROM TRANSFERENCIA WHERE ID = $id") ;
commitTransaction();
echo "<script type='text/javascript'>";
if(mysqli_errno($connection) == 0) {
    echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Transferência removida com sucesso!', lista);});";
} else {
    echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Transferência não pôde ser removida!!', lista);});";
}
echo "function lista() {document.location.href = 'list.php'; }";
echo "</script>";
