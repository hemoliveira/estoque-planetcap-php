<?php
include('../cabecalho.php');
include('perfil.php');

$id = (int) ($_POST['id'] ?? 0);

executeQuery("DELETE FROM TROCA WHERE ID = $id") ;
echo "<script type='text/javascript'>";
if(mysqli_errno($connection) == 0) {
    echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Troca removida com sucesso!', lista);});";
} else {
    echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Troca não pôde ser removida!!', lista);});";
}
echo "function lista() {document.location.href = 'list.php'; }";
echo "</script>";
