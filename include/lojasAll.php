<?php
// busca informacoes das lojas
echo "\n<script type='text/javascript'>\n";
$sql = "SELECT LOJA.ID, LOJA.NOME FROM LOJA";
$sql = $sql . " WHERE PLANET = 1";
$sql = $sql . " ORDER BY LOJA.ORDEM";
$result = executeQuery($sql);
$nbrows = mysqli_num_rows($result);
if($nbrows>0){
    $arrLojas = [];
    while($recLojas = mysqli_fetch_array($result)){
        $arrLojas[] = $recLojas;
    }
    $jsonresult = json_encode($arrLojas);
    echo 'var lojas = {"total":"'.$nbrows.'","results":'.$jsonresult.'};'."\n";
} else {
    echo 'var lojas = {"total":"0", "results":""};'."\n";
}
echo "
var lojasStore = new Ext.data.Store({
    proxy: new Ext.data.MemoryProxy(lojas),
    reader: new Ext.data.JsonReader({
        root: 'results',
        totalProperty: 'total',
        id: 'ID'
    }
    , [
    { name: 'NOME' }
    ])
});
var comboLojas = new Ext.form.ComboBox({
    store: lojasStore,
    typeAhead: true,
    forceSelection: true,
    triggerAction: 'all',
    fieldLabel: 'Loja',
    displayField:'NOME',
    name: 'LOJA',
    value: '$lojaValue',
    allowBlank: $lojaAllowBlank
});
";
echo "</script>\n";
?>