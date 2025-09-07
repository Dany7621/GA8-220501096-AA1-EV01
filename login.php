<?php
	session_start();	//Se inicia una sesión PHP al principio de todo
	require 'config/conexion.php';	//Se incluye el archivo de conexión a la base de datos

	//Se verifica si se enviaron datos por medio de POST
	if ($_SERVER["REQUEST_METHOD"] == "POST") {
		
		//Se reciben y limpian los datos del formulario POST
		$email = $_POST['email'];
		$password = $_POST['password'];

		//Se predefine la consulta para evitar inyecciones SQL
		$sql = "SELECT id, email, password FROM usuarios WHERE email = ?";
		$stmt = $conexion->prepare($sql);
		$stmt->execute([$email]);
		$usuario = $stmt->fetch(PDO::FETCH_ASSOC);	//Se obtiene al usuario de la base de datos

		//Se verifica si el usuario existe y si la contraseña es correcta
		if ($usuario && password_verify($password, $usuario['password'])) {
			
			//Se guardan los datos del usuario ingresado en la sesión PHP
			$_SESSION['user_id'] = $usuario['id'];
			$_SESSION['user_email'] = $usuario['email'];
			header("Location: pages/facturas.php");	//Se redirige al usuario a la página de inicio indicada
			exit();	//Se detiene la ejecución del script para dar paso a otros
		} else {
			header("Location: index.html?error=1");	//Se redirige al usuario a la página de login junto al error
			exit();
		}
	} else {
		header("Location: index.html");	// Si alguien intenta acceder a login.php directamente, se redirige al login
		exit();
	}
?>