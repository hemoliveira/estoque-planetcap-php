<?php
include('../cabecalho.php');
include('perfil.php');

$id = (int) ($_POST['id'] ?? 0);

beginTransaction();
executeQuery("DELETE FROM ENTRADA_PRODUTO WHERE ID_ENTRADA = $id");
executeQuery("DELETE FROM ENTRADA WHERE ID = $id");
commitTransaction();
echo "<script type='text/javascript'>";
if(mysqli_errno($connection) == 0) {
    echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Entrada removida com sucesso!', lista);});";
} else {
    echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Entrada não pôde ser removida!!', lista);});";
}
echo "function lista() {document.location.href = 'list.php'; }";
echo "</script>";
