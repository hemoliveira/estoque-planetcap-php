<?php
$perfil = $perfil ?? '';
$contexto = $contexto ?? '';
if($perfil != 'GERENTE' && $perfil != 'LOJA' && $perfil != 'SUPERVISOR' && $perfil != 'ADMINISTRADOR') {
    header("Location: $contexto/index.php");
}
