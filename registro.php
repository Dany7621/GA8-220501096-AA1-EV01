<?php
    //Se inicia la sesión para poder manejar mensajes de error o éxito
    session_start();
    $error = null;

    //Se verifica si el formulario ha sido enviado
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        //Se incluye la conexión a la base de datos
        require 'config/conexion.php';

        $nombre = $_POST['nombre'];
        $email = $_POST['email'];
        $password_plana = $_POST['password'];

        //Validaciones básicas
        if (empty($nombre) || empty($email) || empty($password_plana)) {
            $error = "Todos los campos son obligatorios.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "El formato del correo electrónico no es válido.";
        } else {
            // --- Proceso de registro ---

            //Se hashea la contraseña para guardarla de forma segura
            $password_hasheada = password_hash($password_plana, PASSWORD_DEFAULT);

            try {
                //Se prepara la consulta para insertar el nuevo usuario
                $sql = "INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)";
                $stmt = $conexion->prepare($sql);
                $stmt->execute([$nombre, $email, $password_hasheada]);

                //Si todo sale bien, se redirige al login
                header('Location: index.html?status=registered');
                exit();

            } catch (PDOException $e) {
                //Se captura un error si el email ya existe (código de error SQL 23000)
                if ($e->getCode() == 23000) {
                    $error = "Este correo electrónico ya está registrado.";
                } else {
                    //Otro tipo de error en la base de datos
                    $error = "Error al registrar el usuario. Por favor, intente de nuevo.";
                }
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="es">
	<head>
		<meta charset="utf-8">
		<link rel="stylesheet" href="public/css/style.css"> 
		<title>Registro de Usuario</title>
	</head>
	<body>
		<div class="center">
			<h1>Registro</h1>

			<!-- Bloque para mostrar mensajes de error -->
			<?php if ($error): ?>
				<p class="error-message"><?php echo $error; ?></p>
			<?php endif; ?>

			<form method="POST" action="registro.php">
				<div class="txt_field">
					<input type="text" name="nombre" required>
					<span></span>
					<label>Nombre Completo</label>
				</div>
				
				<div class="txt_field">
					<input type="email" name="email" required>
					<span></span>
					<label>Correo electrónico</label>
				</div>
				
				<div class="txt_field">
					<input type="password" name="password" required>
					<span></span>
					<label>Contraseña</label>
				</div>
				
				<input type="submit" class="btn" value="Registrarse">
				<div class="signup_link">
					¿Ya tienes una cuenta? <a href="index.html">Ingresa aquí</a>
				</div>
			</form>
		</div>
	</body>
</html>