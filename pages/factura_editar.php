<?php
    session_start();
	
    if (!isset($_SESSION['user_id'])) { header("Location: ../index.html"); exit(); }
    require '../config/conexion.php';
    $email_usuario = $_SESSION['user_email'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id = $_POST['id'];
        $fecha = $_POST['fecha'];
        $cliente_id = $_POST['cliente_id'];
        $producto_id = $_POST['producto_id'];
        $cantidad = $_POST['cantidad'];

        $sql = "UPDATE facturas SET fecha = ?, cliente_id = ?, producto_id = ?, cantidad = ? WHERE id = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$fecha, $cliente_id, $producto_id, $cantidad, $id]);

        header('Location: facturas.php?status=updated');
        exit();
    }

    $factura = null;
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $stmt = $conexion->prepare("SELECT * FROM facturas WHERE id = ?");
        $stmt->execute([$id]);
        $factura = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    if (!$factura) { 
		header('Location: facturas.php');
		exit();
	}
    $clientes = $conexion->query("SELECT id, nombre, apellido FROM clientes ORDER BY nombre ASC")->fetchAll(PDO::FETCH_ASSOC);
    $productos = $conexion->query("SELECT id, nombre_parte FROM productos ORDER BY nombre_parte ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
	<head>
		<title>Editar Factura</title>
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
					<a href="../config/logout.php" class="logout-link">Salir</a>
				</div>
			</div>
			
			<div class="content">
				<div class="edit-form">
					<h1>Editar Factura</h1>
					<form method="POST" action="factura_editar.php">
						<input type="hidden" name="id" value="<?php echo $factura['id']; ?>">
						<div class="form-group">
							<label for="fecha">Fecha</label>
							<input type="date" name="fecha" value="<?php echo htmlspecialchars($factura['fecha']); ?>" required>
						</div>
						
						<div class="form-group">
							<label for="cliente_id">Cliente</label>
							<select name="cliente_id" required>
								<?php foreach ($clientes as $cliente): ?>
									<option value="<?php echo $cliente['id']; ?>" <?php if ($cliente['id'] == $factura['cliente_id']) echo 'selected'; ?>>
										<?php echo htmlspecialchars($cliente['nombre'] . ' ' . $cliente['apellido']); ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>
						
						<div class="form-group">
							<label for="producto_id">Producto</label>
							<select name="producto_id" required>
								<?php foreach ($productos as $producto): ?>
									<option value="<?php echo $producto['id']; ?>" <?php if ($producto['id'] == $factura['producto_id']) echo 'selected'; ?>>
										<?php echo htmlspecialchars($producto['nombre_parte']); ?>
									</option>
								<?php endforeach; ?>
							</select>
						</div>
						
						<div class="form-group">
							<label for="cantidad">Cantidad</label>
							<input type="number" name="cantidad" value="<?php echo htmlspecialchars($factura['cantidad']); ?>" min="1" required>
						</div>
						
						<div class="form-actions">
							<a href="facturas.php" class="btn-cancel">Cancelar</a>
							<button type="submit" class="btn-save">Guardar Cambios</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</body>
</html>
