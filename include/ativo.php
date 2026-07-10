<?php
echo "
<script type='text/javascript'>
var comboAtivo = new Ext.form.ComboBox({
    store: [['Sim','Sim'],['Não','Não']],
    typeAhead: true,
    forceSelection: true,
    triggerAction: 'all',
    fieldLabel: 'Ativo',
    name: 'ATIVO',
    value: '$ativoValue',
    allowBlank: $ativoAllowBlank
});
</script>
";
?>