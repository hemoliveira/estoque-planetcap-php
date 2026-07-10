<?php
include('config.php');
include('sistema.php');

$username = $_POST["username"] ?? '';
$password = $_POST["password"] ?? '';

// Escape user inputs to prevent SQL Injection
global $connection;
$usernameEscaped = mysqli_real_escape_string($connection, $username);

$query = "SELECT * FROM USUARIO WHERE USERNAME = '$usernameEscaped'";
$result = executeQuery($query);
$row = mysqli_fetch_array($result);

$authenticated = false;
if ($row) {
    if (password_verify($password, $row['PASSWORD'])) {
        $authenticated = true;
    } elseif (hash_equals($row['PASSWORD'], $password)) {
        // Migra senha legada em texto puro para hash no primeiro login bem-sucedido
        $authenticated = true;
        $novoHashEscaped = mysqli_real_escape_string($connection, password_hash($password, PASSWORD_DEFAULT));
        $idUsuario = (int) $row['ID_USUARIO'];
        executeQuery("UPDATE USUARIO SET PASSWORD = '{$novoHashEscaped}' WHERE ID_USUARIO = {$idUsuario}");
    }
}

if($authenticated && $row['USERNAME'] == $username){
    if(($row[$SISTEMA] ?? 0) == 1) {
        setcookie("usuario",  $username);
        setcookie("perfil",  $row['PERFIL']);
        $ip = mysqli_real_escape_string($connection, $_SERVER['REMOTE_ADDR'] ?? '');
        executeQuery("INSERT INTO USUARIO_ACESSO (USERNAME,DATA,IP,SISTEMA) VALUES ('{$row['USERNAME']}','".date("Y-m-d H:i:s")."','{$ip}','$SISTEMA')");
        echo "{success: true}";
    } else {
        echo "{success: false, errors: { reason: 'Usuário sem permissão de acesso!' }}";
    }
} else {
    echo "{success: false, errors: { reason: 'Usuário ou Senha inválida. Tente novamente!' }}";
}