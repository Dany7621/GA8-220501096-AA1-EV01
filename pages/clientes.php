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
		<title>Consulta de Clientes</title>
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
						<h1>Clientes</h1>
						<p>Registro de Clientes</p>
					</div>
					<a href="cliente_crear.php" class="btn-add">Añadir Cliente</a>
				</div>
				
				<div class="tabla-container">
					<table>
						<thead>
							<tr>
								<th>Nombre</th>
								<th>Apellido</th>
								<th>Cédula</th>
								<th>Dirección</th>
								<th>Email</th>
								<th>Teléfono</th>
								<th>Opciones</th>
							</tr>
						</thead>
						<tbody>
							<?php
								//Se predefine la consulta SQL para obtener la información de todos los clientes
								$sql = "SELECT id, nombre, apellido, cedula, direccion, email, telefono FROM clientes ORDER BY nombre ASC";
								
								//Se ejecuta la consulta y se crea una fila con contenido por resultado
								foreach ($conexion->query($sql) as $fila) {
									echo "<tr>";
									
									//Se utiliza htmlspecialchars() para evitar ataques XSS
									echo "<td>" . htmlspecialchars($fila['nombre']) . "</td>";
									echo "<td>" . htmlspecialchars($fila['apellido']) . "</td>";
									
									// Se utiliza ?? '' para proveer una cadena vacía si el valor es NULL
									echo "<td>" . htmlspecialchars($fila['cedula'] ?? '') . "</td>";
									echo "<td>" . htmlspecialchars($fila['direccion'] ?? '') . "</td>";
									echo "<td>" . htmlspecialchars($fila['email'] ?? '') . "</td>";
									echo "<td>" . htmlspecialchars($fila['telefono'] ?? '') . "</td>";
									
									//Se transfiere el 'id' del cliente por la URL en caso de modificar o eliminar
									echo '<td>
											<a href="cliente_editar.php?id=' . $fila['id'] . '">Modificar</a>
											<a href="cliente_eliminar.php?id=' . $fila['id'] . '" onclick="return confirm(\'¿Está seguro de eliminar este cliente?\')">Eliminar</a>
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
