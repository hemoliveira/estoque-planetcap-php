<?php
setcookie("usuario", '', time() - 3600, "/");
setcookie("perfil", '', time() - 3600, "/");
header("Location: /login.php");
exit;
