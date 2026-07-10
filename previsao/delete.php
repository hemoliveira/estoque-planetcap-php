<?php
include('../cabecalho.php');
include('perfil.php');

$id = (int) ($_POST['id'] ?? 0);

beginTransaction();
executeQuery("DELETE FROM PREVISAO_PRODUTO WHERE ID_PREVISAO = $id");
executeQuery("DELETE FROM PREVISAO WHERE ID = $id");
commitTransaction();
echo "<script type='text/javascript'>";
if(mysqli_errno($connection) == 0) {
    echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Previsão removida com sucesso!', lista);});";
} else {
    echo "Ext.onReady(function(){Ext.Msg.alert('Aviso', 'Previsão não pôde ser removida!!', lista);});";
}
echo "function lista() {document.location.href = 'list.php'; }";
echo "</script>";
