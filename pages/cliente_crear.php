<?php
    session_start();
	
	//Se verifica que el usuario ha iniciado sesión
    if (!isset($_SESSION['user_id'])) {
		header("Location: ../index.html");
		exit();
	}
    require '../config/conexion.php';
    $email_usuario = $_SESSION['user_email'];	//Se recupera el email del usuario para mostrarlo

	//Lógica para procesar el formulario cuando se envía con el método POST
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
		//Se reciben los datos del formulario
		$nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $cedula = $_POST['cedula'];
        $direccion = $_POST['direccion'];
        $email = $_POST['email'];
        $telefono = $_POST['telefono'];
		
		try {
			//Se prepara la consulta INSERT para añadir un nuevo usuario
			$sql = "INSERT INTO clientes (nombre, apellido, cedula, direccion, email, telefono) VALUES (?, ?, ?, ?, ?, ?)";
			$stmt = $conexion->prepare($sql);
			$stmt->execute([$nombre, $apellido, $cedula, $direccion, $email, $telefono]);

			header('Location: clientes.php?status=added');	// Se redirije al usuario a la lista de productos
			exit();
        } catch (PDOException $e) {
            header('Location: clientes.php?status=error');	// En caso de error, se manda un mensaje
            exit();
        }
    }
?>

<!DOCTYPE html>
<html lang="es">
	<head>
		<title>Añadir Nuevo Cliente</title>
		<link rel="stylesheet" href="../public/css/styles.css">
	</head>
	<body>
		<div class="container">
			<div class="sidebar">
				<h2>Isad</h2>
				<ul>
					<a href="facturas.php"><li>Facturas</li></a>
					<a href="clientes.php"><li>Clientes</li></a>
					<a href="productos.php"><li>Productos</li></a>
				</ul>
				<div class="sidebar-footer">
					<h3>Bienvenido<br>
						<?php echo htmlspecialchars($email_usuario);?>
					</h3>
					<a href="logout.php" class="logout-link">Salir</a>
				</div>
			</div>
			
			<div class="content">
				<div class="edit-form">
					<h1>Añadir Nuevo Cliente</h1>
					<form method="POST" action="cliente_crear.php">
						<div class="form-group">
							<label for="nombre">Nombre</label>
							<input type="text" id="nombre" name="nombre" required>
						</div>
						
						<div class="form-group">
							<label for="apellido">Apellido</label>
							<input type="text" id="apellido" name="apellido" required>
						</div>
						
						<div class="form-group">
							<label for="cedula">Cédula</label>
							<input type="number" id="cedula" name="cedula" required>
						</div>
						
						<div class="form-group">
							<label for="direccion">Dirección</label>
							<input type="text" id="direccion" name="direccion">
						</div>
						
						<div class="form-group">
							<label for="email">Correo Electrónico</label>
							<input type="email" id="email" name="email">
						</div>
						
						<div class="form-group">
							<label for="telefono">Teléfono</label>
							<input type="tel" id="telefono" name="telefono">
						</div>
						
						<div class="form-actions">
							<a href="clientes.php" class="btn-cancel">Cancelar</a>
							<button type="submit" class="btn-save">Guardar Cliente</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</body>
</html>
