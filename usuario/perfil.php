<?php
$perfil = $perfil ?? '';
$contexto = $contexto ?? '';
if($perfil != 'ADMINISTRADOR') {
    header("Location: $contexto/index.php");
}
