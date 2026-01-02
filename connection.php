<?php 

    $conexion = "mysql:dbname=usuariosdb;host = 127.0.0.1";
    $usuario = "root";
    $pass = "";

    try {

        $pdo = new PDO($conexion, $usuario, $pass, array(PDO::MYSQL_ATTR_INIT_COMMAND=>"SET NAMES utf8"));

    } catch (PDOException $ex) {
        echo ("Error: ".$ex -> getMessage());
    }

?>