<?php
    session_start();

    //Se verifica que el usuario ha iniciado sesión
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../index.html");
        exit();
    }
    require '../config/conexion.php';
    $email_usuario = $_SESSION['user_email'];

    //Lógica para procesar el formulario cuando se envía con el método POST
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
		//Se reciben los datos del formulario
        $estado = $_POST['estado'];
        $nombre_parte = $_POST['nombre_parte'];
        $precio = $_POST['precio'];
        $cantidad = $_POST['cantidad'];

        try {
            //Se prepara la consulta INSERT para añadir un nuevo producto
            $sql = "INSERT INTO productos (estado, nombre_parte, precio, cantidad) VALUES (?, ?, ?, ?)";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([$estado, $nombre_parte, $precio, $cantidad]);
            
			header('Location: productos.php?status=added');	// Se redirije al usuario a la lista de productos
            exit();
        } catch (PDOException $e) {
            header('Location: productos.php?status=error');	// En caso de error, se manda un mensaje
            exit();
        }
    }

    // Se consultan todos los estados disponibles para llenar el menú de selección
    $sql_estados = "SELECT nombre FROM estados ORDER BY nombre ASC";
    $estados = $conexion->query($sql_estados)->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Añadir Nuevo Producto</title>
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
                <div class="edit-form">
                    <h1>Añadir Nuevo Producto</h1>
                    <form method="POST" action="producto_crear.php">
                        <div class="form-group">
                            <label for="estado">Estado</label>
                            
							<!-- Menú de selección con datos extraídos de la base de datos -->
                            <select id="estado" name="estado" required>
                                <option value="" disabled selected>Seleccione un estado...</option>
                                <?php foreach ($estados as $estado_opcion): ?>
                                    <option value="<?php echo htmlspecialchars($estado_opcion); ?>">
                                        <?php echo htmlspecialchars($estado_opcion); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="nombre_parte">Nombre de la Parte</label>
                            <input type="text" id="nombre_parte" name="nombre_parte" required>
                        </div>

                        <div class="form-group">
                            <label for="precio">Precio</label>
                            <input type="number" step="0.01" id="precio" name="precio" required>
                        </div>

                        <div class="form-group">
                            <label for="cantidad">Cantidad</label>
                            <input type="number" id="cantidad" name="cantidad" required>
                        </div>

                        <div class="form-actions">
                            <a href="productos.php" class="btn-cancel">Cancelar</a>
                            <button type="submit" class="btn-save">Guardar Producto</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </body>
</html>
