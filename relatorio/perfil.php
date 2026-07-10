<?php
if($perfil != 'SUPERVISOR' && $perfil != 'ADMINISTRADOR') {
    header("Location: $contexto/index.php");
}
