<?php
$perfil = $perfil ?? '';
$contexto = $contexto ?? '';
if($perfil != 'SUPERVISOR' && $perfil != 'ADMINISTRADOR') {
    header("Location: $contexto/index.php");
}
