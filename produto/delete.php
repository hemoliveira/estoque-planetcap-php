<?php
include('../cabecalho.php');
include('perfil.php');

$id = (int) ($_POST['id'] ?? 0);

executeQuery("DELETE FROM PRODUTO WHERE ID = '$id'") ;
echo "<script type='text/javascript'>";
if(mysqli_errno($connection) == 0) {
    echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Produto removido com sucesso!', lista);});";
} else {
    echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Produto não pôde ser removido, está sendo referenciado no estoque!', lista);});";
}
echo "function lista() {document.location.href = 'list.php'; }";
echo "</script>";
