<?php
include 'conexion.php';

    
$codigo = $_GET['codigo'];
$query_eliminar = "DELETE FROM bodegas WHERE codigo = '$codigo'";
    
$result = pg_query($dbconn, $query_eliminar);

if ($result) {

    header("Location: ../index.php?mensaje=eliminado");
    exit();
}else {
       
    die("Error al eliminar la bodega: " . pg_last_error($dbconn));
}

?>