<?php
    session_start();

    if (!isset($_SESSION['user_id'])) {
        header("Location: ../index.html");
        exit();
    }
    require '../config/conexion.php';
    $email_usuario = $_SESSION['user_email'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Facturas</title>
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
                    <h1>Facturas</h1>
                    <p>Registro de facturas</p>
                </div>
                <a href="factura_crear.php" class="btn-add">Añadir Factura</a>
            </div>
            
            <div class="tabla-container">
                <table>
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Cliente</th>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            //Se predefine la consulta SQL para obtener la información de todas las facturas
                            $sql = "SELECT 
                                        f.id, 
                                        f.fecha, 
                                        f.cantidad, 
                                        c.nombre AS cliente_nombre, 
                                        c.apellido AS cliente_apellido,
                                        p.nombre_parte AS producto_nombre
                                    FROM 
                                        facturas f
                                    JOIN 
                                        clientes c ON f.cliente_id = c.id
                                    JOIN 
                                        productos p ON f.producto_id = p.id
                                    ORDER BY 
                                        f.fecha DESC";
                            
							//Se ejecuta la consulta y se crea una fila con contenido por resultado
                            foreach ($conexion->query($sql) as $fila) {
                                echo "<tr>";
                                
								//Se utiliza htmlspecialchars() para evitar ataques XSS
								echo "<td>" . htmlspecialchars(date("d/m/Y", strtotime($fila['fecha']))) . "</td>";
                                echo "<td>" . htmlspecialchars($fila['cliente_nombre'] . ' ' . $fila['cliente_apellido']) . "</td>";
                                echo "<td>" . htmlspecialchars($fila['producto_nombre']) . "</td>";
                                echo "<td>" . htmlspecialchars($fila['cantidad']) . "</td>";
                                
								//Se transfiere el 'id' de la factura por la URL en caso de modificar o eliminar
								echo '<td>
                                        <a href="factura_editar.php?id=' . $fila['id'] . '">Modificar</a>
                                        <a href="factura_eliminar.php?id=' . $fila['id'] . '" onclick="return confirm(\'¿Está seguro de eliminar esta Factura?\')">Eliminar</a>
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
