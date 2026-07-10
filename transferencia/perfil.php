<?php
$perfil = $perfil ?? '';
$contexto = $contexto ?? '';
if($perfil != 'GERENTE' && $perfil != 'SUPERVISOR' && $perfil != 'ADMINISTRADOR') {
    header("Location: $contexto/index.php");
}
