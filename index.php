<?php
include 'controladores/conexion.php';
include 'controladores/consultas_bodega.php'

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba Tecnica - Jorge Pacheco</title>
    <link rel="stylesheet" href="css/style.css?v=1.4">
    <script src="script.js?v=1"></script>
</head>
<body>

    <header>
        <h1>Sistema de Bodegas</h1>
    </header>

    <!--SECCION DE FORMULARION INGRESAR BODEGAS -->
    <section>
        <h3>Agregar Bodega</h3>
        <form action="controladores/guardar_bodega.php" id="formularioBodega" method="post">
            <div>
                <label>Código:</label>
                <input type="text" name="codigo" id="codigo" maxlength="5" required>
            </div>

            <div>
                <label>Nombre de Bodega:</label>
                <input type="text" name="nombre" id="nombre" maxlength="100" required> 
            </div>

            <div>
                <label>Dirección</label>
                <input type="text" name="direccion" id="direccion" required>
            </div>
            
            <div>
                <label>Dotación (Empleados)</label>
                <input type="number" name="dotacion" id="dotacion" min="0" required>
            </div>

            <div>
                <label>Encargados</label>
                <div>
                    <table class="encargados">
                        <thead>
                            <tr>
                                <th>RUN</th>
                                <th>Nombre</th>
                                <th>Primer Apellido</th>
                                <th>Segundo Apellido</th>
                                <th>Dirección</th>
                                <th>Telefono</th>
                                <th>Aregar</th>
                            </tr>
                        </thead>
                        <tbody id="listaencargados">
                            <?php
                                
                                while ($encargados_lista = pg_fetch_array($result_encargados, null, PGSQL_ASSOC)) {
                            ?>
                                <tr>
                                    <td><?php echo $encargados_lista['run']; ?></td>
                                    <td><?php echo $encargados_lista['nombre']; ?></td>
                                    <td><?php echo $encargados_lista['primer_apellido']; ?></td>
                                    <td><?php echo $encargados_lista['segundo_apellido']; ?></td>
                                    <td><?php echo $encargados_lista['direccion']; ?></td>
                                    <td><?php echo $encargados_lista['telefono']; ?></td>
                                    
                                    <td class="text-center">
                                        <input type="checkbox" name="encargados[]" value="<?php echo $encargados_lista['run']; ?>">
                                    </td>
                                </tr>
                            <?php
                                } 
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <button type="submit" class="btn-guardar">Guardar Bodega</button>
        </form>
    </section>


    <!--SECCION DE BODEGAS -->
    <section>
        <div style="margin-bottom: 15px; text-align: right;">
                <label for="estado" style="display:inline-block; margin-right: 10px;">Filtrar por estado:</label>
                
                <select name="estado" id="estado" onchange="cambiarEstado()" style="width: 200px; display: inline-block;">
                    <option value="ambos" selected>Ambos</option>
                    <option value="Activada" >Activada</option>
                    <option value="Desactivada">Desactivada</option>
                </select>
        </div>
        <div>
            <h3 class="titulo-bodega">Bodegas Agregadas</h3>
            
            <table class="encargados">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Dirección</th>
                        <th>Dotación</th>
                        <th>Encargado(s)</th>
                        <th>Fecha Creación</th>
                        <th>Estado</th>
                        <th>Editar/Eliminar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if (pg_num_rows($result_lista) > 0) {
                            while ($bodega = pg_fetch_array($result_lista, null, PGSQL_ASSOC)) {
                                $fecha_formateada = date("d-m-Y H:i", strtotime($bodega['fecha_creacion']));
                        ?>
                                <tr class="fila-bodega" data-estado="<?php echo $bodega['estado']; ?>">
                                    <td><?php echo $bodega['codigo']; ?></td>
                                    <td><?php echo $bodega['nombre']; ?></td>
                                    <td><?php echo $bodega['direccion']; ?></td>
                                    <td><?php echo $bodega['dotacion']; ?></td>
                                    <td><?php echo $bodega['encargados_nombres'] ? $bodega['encargados_nombres'] : 'Sin asignar'; ?></td>
                                    <td><?php echo $fecha_formateada; ?></td>
                                    <td><?php echo $bodega['estado']; ?></td>
                                    <td class="text-center">
                                        <a href="controladores/eliminar_bodega.php?codigo=<?php echo $bodega['codigo']; ?>" 
                                        class="btn-eliminar" 
                                        onclick="return confirm('¿Estás seguro de que deseas eliminar esta bodega? Esta acción no se puede deshacer.');">
                                        Eliminar
                                        </a>
                                        <a href="editar_bodega.php?codigo=<?php echo $bodega['codigo']; ?>" class="btn-editar">Editar</a>
                                    </td>
                                </tr>
                        <?php
                            } 
                        }else{
                        ?>
                        
                            <tr >
                                <td colspan="8" style="text-align: center;"> De momento no hay bodegas</td>
                            </tr>
                        <?php
                        }
                        ?>
                </tbody>
            </table>
        </div>
    </section>

</body>
</html>