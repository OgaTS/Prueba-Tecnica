<?php
include 'controladores/conexion.php';
include 'controladores/consultas_bodega.php';

if (!isset($_GET['codigo'])) {
    die("Error: No se seleccionó ninguna bodega.");
}
$codigo_bodega = $_GET['codigo'];

$query_bodega = "SELECT * FROM bodegas WHERE codigo = '$codigo_bodega'";
$resultado_bodega = pg_query($dbconn, $query_bodega);
$bodega = pg_fetch_assoc($resultado_bodega);

if (!$bodega) {
    die("Error: La bodega no existe.");
}

$query_asignados = "SELECT encargado_run FROM bodega_encargado WHERE bodega_codigo = '$codigo_bodega'";
$resultado_asignados = pg_query($dbconn, $query_asignados);

$encargados_asignados = [];
while ($row = pg_fetch_assoc($resultado_asignados)) {
    $encargados_asignados[] = $row['encargado_run'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Prueba Tecnica - Jorge Pacheco</title>
    <link rel="stylesheet" href="css/style.css?v=1.4">
</head>
<body>
    <!-- SECCION PARA EDITAR LA BODEGA -->
    <section>
        <h3>Editar Bodega: <?php echo $bodega['nombre']; ?></h3>
        
        <form action="controladores/actualizar_bodega.php" method="post">
            
            <div>
                <label>Código:</label>
                <input type="text" name="codigo" value="<?php echo $bodega['codigo']; ?>" readonly style="cursor: not-allowed;background-color: #e9ecef;outline: none;">
            </div>

            <div>
                <label>Nombre de Bodega:</label>
                <input type="text" name="nombre" value="<?php echo $bodega['nombre']; ?>" maxlength="100" required> 
            </div>

            <div>
                <label>Dirección</label>
                <input type="text" name="direccion" value="<?php echo $bodega['direccion']; ?>" required>
            </div>
            
            <div>
                <label>Dotación (Empleados)</label>
                <input type="number" name="dotacion" value="<?php echo $bodega['dotacion']; ?>" min="0" required>
            </div>

            <div>
                <label>Estado</label>
                <select name="estado" required>
                    <option value="Activada" <?php if($bodega['estado'] == 'Activada') echo 'selected'; ?>>Activada</option>
                    <option value="Desactivada" <?php if($bodega['estado'] == 'Desactivada') echo 'selected'; ?>>Desactivada</option>
                </select>
            </div>

            <div>
                <label>Encargados</label>
                <table class="encargados">
                    <thead>
                        <tr>
                            <th>RUN</th>
                            <th>Nombre</th>
                            <th>Apellidos</th>
                            <th>Asignar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                           
                            
                            while ($encargados_lista = pg_fetch_array($result_encargados, null, PGSQL_ASSOC)) {
                                
                                $esta_marcado = in_array($encargados_lista['run'], $encargados_asignados) ? 'checked' : '';
                        ?>
                                <tr>
                                    <td><?php echo $encargados_lista['run']; ?></td>
                                    <td><?php echo $encargados_lista['nombre']; ?></td>
                                    <td><?php echo $encargados_lista['primer_apellido'] . ' ' . $encargados_lista['segundo_apellido']; ?></td>
                                    <td class="text-center">
                                        <input type="checkbox" name="encargados[]" value="<?php echo $encargados_lista['run']; ?>" <?php echo $esta_marcado; ?>>
                                    </td>
                                </tr>
                        <?php
                            } 
                        ?>
                    </tbody>
                </table>
            </div>
            
            <button type="submit" class="btn-guardar">Actualizar Bodega</button>
            <a href="index.php" class="btn-eliminar" style="text-decoration:none; padding:10px;">Cancelar</a>
        </form>
    </section>
</body>
</html>