<?php
    $host = "localhost";
    $dbname = "sistema_bodegas";
    $user = "postgres"; //Mi user de base de datos
    $password = "jorge"; // Mi contraseña de la base de datos
    $port = "5432";

    $con_str = "host=$host port=$port dbname=$dbname user=$user password=$password";
    $dbconn = pg_connect($con_str);

    if (!$dbconn) {
        die("Error al conectar con la base de Datos.");
    }

    //echo "Conexión exitosa";
?>