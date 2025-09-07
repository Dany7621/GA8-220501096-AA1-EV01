<?php
	session_start();

	if (!isset($_SESSION['user_id'])) {
		header('Location: ../index.html');
		exit();
	}
	require '../config/conexion.php';

	//Se verifica que se haya recibido un ID por la URL
	if (isset($_GET['id'])) {
		$id = $_GET['id'];
		
		try {
			$sql = "DELETE FROM productos WHERE id = ?";
			$stmt = $conexion->prepare($sql);
			$stmt->execute([$id]);
			
			header('Location: productos.php?status=deleted');	//Se actualiza la lista de productos con un mensaje de éxito
			exit();
		} catch (PDOException $e) {
			header('Location: productos.php?status=error');	//Se muestra un mensaje en caso de un error en la base de datos
			exit();
		}
	} else {
		// Si no se proporcionó ningún ID, simplemente se actualiza la página
		header('Location: productos.php');
		exit();
	}
?>