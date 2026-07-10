<?php
echo "\n<script type='text/javascript'>\n";
$queryCategoria = "SELECT ID, NOME FROM CATEGORIA ORDER BY NOME";
$resultCategoria = executeQuery($queryCategoria);
$nbrowsCategoria = mysqli_num_rows($resultCategoria);
if($nbrowsCategoria>0){
    $arrCategoria = [];
    while($recCategoria = mysqli_fetch_array($resultCategoria)){
        $arrCategoria[] = $recCategoria;
    }
    $jsonresultCategoria = json_encode($arrCategoria);
    echo 'var categorias = {"total":"'.$nbrowsCategoria.'","results":'.$jsonresultCategoria.'};'."\n";
} else {
    echo 'var categorias = {"total":"0", "results":""};'."\n";
}

echo "
var categoriasStore = new Ext.data.Store({
    proxy: new Ext.data.MemoryProxy(categorias),
    reader: new Ext.data.JsonReader({
        root: 'results',
        totalProperty: 'total',
        id: 'ID'
    }
    , [
    { name: 'NOME' }
    ])
});
var comboCategorias = new Ext.form.ComboBox({
    store: categoriasStore,
    typeAhead: true,
    forceSelection: true,
    triggerAction: 'all',
    fieldLabel: 'Categoria',
    name: 'CATEGORIA',
    displayField: 'NOME',
    value: '$categoriaValue',
    allowBlank: $categoriaAllowBlank
});
";
echo "</script>\n";
?>