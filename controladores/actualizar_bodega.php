<?php
include 'conexion.php';

$codigo = $_POST['codigo']; 
$nombre = $_POST['nombre'];
$direccion = $_POST['direccion'];
$dotacion = $_POST['dotacion'];
$estado = $_POST['estado'];

$encargados = isset($_POST['encargados']) ? $_POST['encargados'] : [];

$query_actualizar_bodega = "UPDATE bodegas 
                            SET nombre = '$nombre', 
                                direccion = '$direccion', 
                                dotacion = '$dotacion', 
                                estado = '$estado' 
                            WHERE codigo = '$codigo'";

$result_update = pg_query($dbconn, $query_actualizar_bodega);

if ($result_update) {

    $query_borrar_encargados = "DELETE FROM bodega_encargado WHERE bodega_codigo = '$codigo'";
    pg_query($dbconn, $query_borrar_encargados);

    foreach ($encargados as $run_seleccionado) {
        $query_insertar_encargado = "INSERT INTO bodega_encargado(bodega_codigo, encargado_run) 
                                     VALUES ('$codigo', '$run_seleccionado')";
        pg_query($dbconn, $query_insertar_encargado);
    }
    
    header("Location: ../index.php?mensaje=actualizado");
    exit();

} else {
    die("Error al actualizar la bodega: " . pg_last_error($dbconn));
}
?>