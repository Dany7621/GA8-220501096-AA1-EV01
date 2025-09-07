<?php
    session_start();

	//Se verifica que el usuario ha iniciado sesión
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../index.html");
        exit();
    }
    require '../config/conexion.php';
    $email_usuario = $_SESSION['user_email'];	//Se recupera el email del usuario para mostrarlo
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Consulta de Productos</title>
        <link rel="stylesheet" href="../public/css/styles.css">
    </head>
    <body>
        <div class="container">
            <div class="sidebar">
                <h2>Isad</h2>
                <ul>
                    <a href="facturas.php"> <li>Facturas</li></a>
                    <a href="clientes.php"> <li>Clientes</li></a>
                    <a href="productos.php"> <li>Productos</li></a>    
                </ul>
                <div class="sidebar-footer">
                    <h3>Bienvenido<br>
                        <?php echo htmlspecialchars($email_usuario); ?>
                    </h3>
                    <a href="../config/logout.php" class="logout-link">Salir</a>
                </div>
            </div>

            <div class="content">
                <div class="content-header">
                    <div>
                        <h1>Productos</h1>
                        <p>Productos disponibles</p>
                    </div>
                    <a href="producto_crear.php" class="btn-add">Añadir producto</a>
                </div>
                
                <div class="tabla-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Estado</th>
                                <th>Parte</th>
                                <th>Precio</th>
                                <th>Cantidad</th>
                                <th>Opciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
								//Se predefine la consulta SQL para obtener la información de todos los productos
                                $sql = "SELECT id, estado, nombre_parte, precio, cantidad FROM productos ORDER BY nombre_parte ASC";
                                
                                //Se ejecuta la consulta y se crea una fila con contenido por resultado
								foreach ($conexion->query($sql) as $fila) {
                                    echo "<tr>";
                                    
									//Se utiliza htmlspecialchars() para evitar ataques XSS
									echo "<td>" . htmlspecialchars($fila['estado']) . "</td>";
                                    echo "<td>" . htmlspecialchars($fila['nombre_parte']) . "</td>";
                                    echo "<td>$" . number_format($fila['precio'], 2, '.', ',') . "</td>"; //Se normaliza el valor en forma de dinero
                                    echo "<td>" . htmlspecialchars($fila['cantidad']) . "</td>";
                                    
									//Se transfiere el 'id' del producto por la URL en caso de modificar o eliminar
									echo '<td>
                                            <a href="producto_editar.php?id=' . $fila['id'] . '">Modificar</a>
                                            <a href="producto_eliminar.php?id=' . $fila['id'] . '" onclick="return confirm(\'¿Está seguro de eliminar este producto?\')">Eliminar</a>
                                          </td>';
                                    echo "</tr>";
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </body>
</html>

