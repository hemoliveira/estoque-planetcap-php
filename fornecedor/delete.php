<?php
include('../cabecalho.php');
include('perfil.php');

$id = (int) ($_POST['id'] ?? 0);

executeQuery("DELETE FROM FORNECEDOR WHERE ID = '$id'");
echo "<script type='text/javascript'>";
global $connection;
if(mysqli_errno($connection) == 0) {
    echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Fornecedor removido com sucesso!', lista);});";
} else {
    echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Fornecedor não pôde ser removido, está sendo referenciado em um produto!', lista);});";
}
echo "function lista() {document.location.href = 'list.php'; }";
echo "</script>";
