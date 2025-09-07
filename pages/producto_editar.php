<?php
	session_start();

	if (!isset($_SESSION['user_id'])) {
		header("Location: ../index.html");
		exit();
	}
	require '../config/conexion.php';

	//Método para procesar el formulario con POST
	if ($_SERVER["REQUEST_METHOD"] == "POST") {
		
		//Se 'limpian' los datos del formulario
		$id = $_POST['id'];
		$estado = trim($_POST['estado']);
		$nombre_parte = trim($_POST['nombre_parte']);
		$precio = $_POST['precio'];
		$cantidad = $_POST['cantidad'];

		try {
			$sql = "UPDATE productos SET estado = ?, nombre_parte = ?, precio = ?, cantidad = ? WHERE id = ?";
			$stmt = $conexion->prepare($sql);
			$stmt->execute([$estado, $nombre_parte, $precio, $cantidad, $id]);
			header('Location: productos.php?status=updated');
			exit();
		} catch (PDOException $e) {
			header('Location: productos.php?status=error');
			exit();
		}
	}

	//Método para imprimir los datos en el formulario con GET
	$producto = null;
	if (isset($_GET['id'])) {
		$id = $_GET['id'];
		$sql = "SELECT * FROM productos WHERE id = ?";
		$stmt = $conexion->prepare($sql);
		$stmt->execute([$id]);
		$producto = $stmt->fetch(PDO::FETCH_ASSOC);
	}

	if (!$producto) {
		header('Location: productos.php?status=notfound');
		exit();
	}

	$email_usuario = $_SESSION['user_email'];
?>

<!DOCTYPE html>
<html lang="es">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Editar Producto</title>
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
				<form class="edit-form" method="POST" action="producto_editar.php">
					<h1>Editar Producto</h1>
					
					<!-- Campo oculto para enviar el ID del producto que se está editando -->
					<input type="hidden" name="id" value="<?php echo $producto['id']; ?>">
					
					<div class="form-group">
						<label for="estado">Estado</label>
						<input type="text" id="estado" name="estado" value="<?php echo htmlspecialchars($producto['estado']); ?>" required>
					</div>
					
					<div class="form-group">
						<label for="nombre_parte">Nombre de la Parte</label>
						<input type="text" id="nombre_parte" name="nombre_parte" value="<?php echo htmlspecialchars($producto['nombre_parte']); ?>" required>
					</div>

					<div class="form-group">
						<label for="precio">Precio</label>
						<input type="number" step="0.01" id="precio" name="precio" value="<?php echo htmlspecialchars($producto['precio']); ?>" required>
					</div>

					<div class="form-group">
						<label for="cantidad">Cantidad</label>
						<input type="number" id="cantidad" name="cantidad" value="<?php echo htmlspecialchars($producto['cantidad']); ?>" required>
					</div>

					<div class="form-actions">
						<a href="productos.php" class="btn-cancel">Cancelar</a>
						<button type="submit" class="btn-save">Guardar Cambios</button>
					</div>
				</form>
			</div>
		</div>
	</body>
</html>