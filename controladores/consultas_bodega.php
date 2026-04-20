<?php
include 'conexion.php';


//  CONSULTA DE LAS BODEGAS 
$query_lista = "SELECT b.codigo,b.nombre,b.direccion,b.dotacion,b.fecha_creacion,b.estado,STRING_AGG(e.nombre || ' ' || e.primer_apellido, ', ') AS encargados_nombres
                FROM bodegas b
                INNER JOIN bodega_encargado be ON b.codigo = be.bodega_codigo
                INNER JOIN encargados e ON be.encargado_run = e.run
                GROUP BY b.codigo, b.nombre, b.direccion, b.dotacion, b.fecha_creacion, b.estado
                ORDER BY b.fecha_creacion DESC"; 

$result_lista = pg_query($dbconn, $query_lista) or die('Error: ' . pg_last_error());

// CONSULTAS DE ENCARGADOS
$query = "SELECT * FROM encargados ORDER BY run ASC"; 
$result_encargados = pg_query($dbconn, $query) or die('Error en la consulta: ' . pg_last_error());


?>