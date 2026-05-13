<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$banco = "db_final_epico_panois";
$usuario = "root";
$senha = "usbw";

try {

    $PDO = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8",
        $usuario,
        $senha
    );

    $PDO->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch(PDOException $erro){

    die("Erro de conexão: " . $erro->getMessage());

}
?>