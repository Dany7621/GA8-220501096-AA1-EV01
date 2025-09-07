<?php
    session_start();
	
    if (!isset($_SESSION['user_id'])) { header("Location: ../index.html"); exit(); }
    require '../config/conexion.php';
    $email_usuario = $_SESSION['user_email'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = $_POST['id'];
        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $cedula = $_POST['cedula'];
        $direccion = $_POST['direccion'];
        $email = $_POST['email'];
        $telefono = $_POST['telefono'];

        $sql = "UPDATE clientes SET nombre = ?, apellido = ?, cedula = ?, direccion = ?, email = ?, telefono = ? WHERE id = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$nombre, $apellido, $cedula, $direccion, $email, $telefono, $id]);

        header('Location: clientes.php?status=updated');
        exit();
    }

    $cliente = null;
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $stmt = $conexion->prepare("SELECT * FROM clientes WHERE id = ?");
        $stmt->execute([$id]);
        $cliente = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    if (!$cliente) { header('Location: clientes.php'); exit(); }
?>

<!DOCTYPE html>
<html lang="es">
	<head>
		<title>Editar Cliente</title>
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
				<a href="logout.php" class="logout-link">Salir</a></div>
			</div>
			<div class="content">
				<div class="edit-form">
					<h1>Editar Cliente</h1>
					<form method="POST" action="cliente_editar.php">
						<input type="hidden" name="id" value="<?php echo $cliente['id']; ?>">
						<div class="form-group">
							<label for="nombre">Nombre</label>
							<input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($cliente['nombre']); ?>" required>
						</div>
						
						<div class="form-group">
							<label for="apellido">Apellido</label>
							<input type="text" id="apellido" name="apellido" value="<?php echo htmlspecialchars($cliente['apellido']); ?>" required>
						</div>
						
						<div class="form-group">
							<label for="cedula">Cédula</label>
							<input type="number" id="cedula" name="cedula" value="<?php echo htmlspecialchars($cliente['cedula'] ?? ''); ?>" required>
						</div>
						<div class="form-group">
							<label for="direccion">Dirección</label>
							<input type="text" id="direccion" name="direccion" value="<?php echo htmlspecialchars($cliente['direccion'] ?? ''); ?>">
						</div>
						
						<div class="form-group">
							<label for="email">Correo Electrónico</label>
							<input type="email" id="email" name="email" value="<?php echo htmlspecialchars($cliente['email'] ?? ''); ?>">
						</div>
						
						<div class="form-group">
							<label for="telefono">Teléfono</label>
							<input type="tel" id="telefono" name="telefono" value="<?php echo htmlspecialchars($cliente['telefono'] ?? ''); ?>">
						</div>
						
						<div class="form-actions">
							<a href="clientes.php" class="btn-cancel">Cancelar</a>
							<button type="submit" class="btn-save">Guardar Cambios</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</body>
</html>
