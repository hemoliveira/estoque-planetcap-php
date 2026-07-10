<?php
echo "\n<script type='text/javascript'>\n";
$queryFornecedor = "SELECT ID, NOME FROM FORNECEDOR ORDER BY NOME";
$resultFornecedor = executeQuery($queryFornecedor);
$nbrowsFornecedor = mysqli_num_rows($resultFornecedor);
if($nbrowsFornecedor>0){
    $arrFornecedor = [];
    while($recFornecedor = mysqli_fetch_array($resultFornecedor)){
        $arrFornecedor[] = $recFornecedor;
    }
    $jsonresultFornecedor = json_encode($arrFornecedor);
    echo 'var fornecedores = {"total":"'.$nbrowsFornecedor.'","results":'.$jsonresultFornecedor.'};'."\n";
} else {
    echo 'var fornecedores = {"total":"0", "results":""};'."\n";
}
echo "
var fornecedoresStore = new Ext.data.Store({
    proxy: new Ext.data.MemoryProxy(fornecedores),
    reader: new Ext.data.JsonReader({
        root: 'results',
        totalProperty: 'total',
        id: 'ID'
    }
    , [
    { name: 'NOME' }
    ])
});
var comboFornecedores = new Ext.form.ComboBox({
    store: fornecedoresStore,
    typeAhead: true,
    forceSelection: true,
    triggerAction: 'all',
    fieldLabel: 'Fornecedor',
    name: 'FORNECEDOR',
    displayField: 'NOME',
    value: '$fornecedorValue',
    allowBlank: $fornecedorAllowBlank
});
";
echo "</script>\n";
?>