<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>DASHBOARD</title>
    </head>
    <body>

        <h1>INICIO</h1>
        <!-- Esto no esta terminado quiero hacer una tabla con todas las categorias para que se puedan
         modificar o borrar y ademas habra un enlace para añadir cartas que al añadirla el siguiente formulario
         sea para añadir su carta opuesta -->
        <table border="1" cellspacing="0">
            <tr>
                <?php
                    foreach($datos as $fila){
                       echo "<td value='".$fila['idCategoria']."'>".$fila['nombre']."</td>";
                    }
                ?>
            </tr>
        </table>
            
    
    </body>
</html>