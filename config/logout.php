<?php
	//Es necesario iniciar la sesión para poder acceder a ella y destruirla
	session_start();

	//Se borran los datos guardados como $_SESSION['user_id'].
	session_unset();

	//Se elimina el archivo de sesión del servidor
	session_destroy();

	//Se devuelve al usuario a la página de login
	header("Location: ../index.html");
	exit();
?>
