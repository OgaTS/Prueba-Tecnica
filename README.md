Prueba Técnica - Sistema de Bodegas

Este proyecto es un sistema web para la gestión de bodegas y sus encargados asignados. Está desarrollado utilizando una arquitectura básica orientada a la separación de responsabilidades. 

Tecnologías Utilizadas:
    -Frontend: HTML5, CSS, JavaScript
    -Backend: PHP 
    -Base de datos: PostgreSQL
    -Servidor: Apache (XAMPP)

Instrucciones para levantar el entorno

    -Base de datos:
        -Crear una base de datos en PostgreSQL llamada ‘sistema_bodegas’.
        -Restaurar el archivo adjunto ‘backup_bodegas_pruebatecnica.sql’ para generar las tablas y los datos de prueba iniciales (Encargados y Bodegas).

    -Configuración de PHP:
        -Asegurarse de tener habilitadas las extensiones de PostgreSQL en el archivo ‘php.ini’.

    -Conexión a BD:
        -Entrar al archivo ‘controladores conexion.php’.
        -Modificar las variables ‘$user’ y ‘$password’ con la información local de su servidor PostgreSQL.
        -En conexion.php está comentado donde tiene que ir el cambio como: //Mi user de base de datos y //Mi contraseña de la base de datos.
        -Este proyecto se realizó en la aplicación llamada XAMPP, si se levante en la misma aplicación se tiene que iniciar el apache, agregar la carpeta de PRUEBA_TECNICA en htdocs y después en el navegador entrar a localhost/nombre_de_carpeta/index.php.

Estructura del Código y Explicación

    -Vista
        -index.php: Es la pantalla principal. Contiene el formulario para registrar nuevas bodegas y la tabla que lista las bodegas existentes.
        -editar_bodega.php: Vista dinámica que recibe el código de una bodega, consulta sus datos actuales y permite actualizar su información y encargados.
        -script.js: Contiene la lógica del cliente. Valida que se seleccione al menos un encargado antes de enviar el formulario y maneja el evento automático  del filtro de estado.
        -css/style.css: Hoja de estilos principal del proyecto.
        
    -Lógica carpeta controladores/ 
        -conexion.php: Establece la conexión con PostgreSQL.
        -guardar_bodega.php: Recibe los datos por POST y ejecuta los INSERT tanto en la tabla principal como en la de tabla relacional de encargados.
        -actualizar_bodega.php: Procesa los datos del formulario de edición y realiza el UPDATE en la base de datos.
        -eliminar_bodega.php: captura el código por método GET y ejecuta el DELETE.
        -consultas_bodega.php: Archivo que contiene las consultas SELECT generales, como listado de bodegas y encargados, con esto se evita de ensuciar el código HTML con consultas SQL. Estas consultas también pueden ser reutilizadas en otra página como la consulta de encargados, que se utiliza tanto en el index.php y editar_bodega.php
