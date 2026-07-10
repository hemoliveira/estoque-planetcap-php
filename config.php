<?php

date_default_timezone_set('America/Sao_Paulo');

#$dbserver = "mysql.seu-dominio.com";
$dbserver = "localhost";
$username = "root";
$password = "";
$dbname = "seu_banco_de_dados";

mysqli_report(MYSQLI_REPORT_OFF);
$connection = mysqli_connect($dbserver, $username, $password, $dbname) or handleError('mysqli_connect', mysqli_connect_errno(), mysqli_connect_error());

function executeQuery($sql) {
    global $connection;
    $result = mysqli_query($connection, $sql) or handleError($sql, mysqli_errno($connection), mysqli_error($connection));
    return $result;
}

function beginTransaction() {
    global $connection;
    $sql = "BEGIN";
    mysqli_query($connection, $sql) or handleError($sql, mysqli_errno($connection), mysqli_error($connection));
}

function commitTransaction() {
    global $connection;
    $sql = "COMMIT";
    mysqli_query($connection, $sql) or handleError($sql, mysqli_errno($connection), mysqli_error($connection));
}

function rollbackTransaction() {
    global $connection;
    $sql = "ROLLBACK";
    mysqli_query($connection, $sql) or handleError($sql, mysqli_errno($connection), mysqli_error($connection));
}

function handleError($sql, $errorNumber, $error) {
    if($errorNumber != 1062 && $errorNumber != 1451) {
        $assunto = "Erro Inesperado ".date("Y-m-d H:i:s");
        $msg = "<meta http-equiv='Content-Type' content='text/html; charset=UTF-8'>";
        $usuario = $_COOKIE['usuario'] ?? '';
        $requestUri = $_SERVER['REQUEST_URI'] ?? '';
        $msg .= "<div id='erro' style='padding: 20px;font-family: verdana; font-size: 11px'>{$usuario}<br>{$requestUri}<br><br>$errorNumber - $error<br><br>$sql</div>";

        $headers = "MIME-Version: 1.1\n";
        $headers .= "Content-type: text/html; charset=UTF-8\n";
        $headers .= "From: Suporte <suporte@seu-dominio.com>\n";
        mail("admin@seu-dominio.com", $assunto, $msg, $headers);
        die($msg);
    }
}
