<?php
include('config.php');

$requestUri = $_SERVER['REQUEST_URI'] ?? '';
$username = $_COOKIE["usuario"] ?? '';
$perfil = $_COOKIE["perfil"] ?? '';

// verifica se usuario esta logado no sistema
if(empty($_COOKIE["usuario"])) {
  header("Location: /login.php");
  exit;
}
?>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<link rel="stylesheet" type="text/css" href="/resources/css/ext-all.css" />
<script type="text/javascript" src="/js/ext-base.js"></script>
<script type="text/javascript" src="/js/ext-all.js"></script>
<script type="text/javascript" src="/js/ext-lang-pt_BR.js"></script>
<script type="text/javascript" src="/js/correcoes.js"></script>
<script type="text/javascript">
	Ext.DatePicker.override({
		update : Ext.DatePicker.prototype.update.createSequence(function(){
			var w = 190;
			this.el.setWidth(w + this.el.getBorderWidth("lr"));
			Ext.fly(this.el.dom.firstChild).setWidth(w);
		})
	});
</script>
<div id="cabecalho" style="padding-left: 20px; padding-top: 20px; font-family: verdana; font-size: 9px">
<?php 
    $usuarioCookie = $_COOKIE["usuario"] ?? '';
    echo "Usuário: <b>{$usuarioCookie}</b>, <a href='/senha.php'>Alterar Senha</a>, <a href='/logout.php'>Sair do Sistema</a><br>";
?>
</div>