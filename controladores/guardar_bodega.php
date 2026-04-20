<?php
include 'conexion.php';

$codigo = $_POST['codigo'];
$nombre = $_POST['nombre'];
$direccion = $_POST['direccion'];
$dotacion = $_POST['dotacion'];

$encargados = isset($_POST['encargados']) ? $_POST['encargados'] : [];

$query_bodegas = "INSERT INTO bodegas (codigo, nombre, direccion, dotacion) VALUES ('$codigo','$nombre','$direccion', '$dotacion')";
$result_bodegas = pg_query($dbconn, $query_bodegas);

if ($result_bodegas) {
    
    foreach ($encargados as $run_seleccionado) {
        $query_encargados = "INSERT INTO bodega_encargado(bodega_codigo, encargado_run) VALUES ('$codigo', '$run_seleccionado')";
        
        pg_query($dbconn, $query_encargados); 
    }

} else {
    die("Error al guardar la bodega: " . pg_last_error($dbconn));
}

header("Location: ../index.php?mensaje=exito");
exit();
?>