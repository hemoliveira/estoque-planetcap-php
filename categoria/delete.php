<?php
include('../cabecalho.php');
include('perfil.php');

$id = (int) ($_POST['id'] ?? 0);

executeQuery("DELETE FROM CATEGORIA WHERE ID = $id");
echo "<script type='text/javascript'>";
global $connection;
if(mysqli_errno($connection) == 0) {
    echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Categoria removida com sucesso!', lista);});";
} else {
    echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Categoria não pôde ser removida, está sendo referenciada em um produto!', lista);});";
}
echo "function lista() {document.location.href = 'list.php'; }";
echo "</script>";
