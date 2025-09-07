<?php

//Parámetros de conexión
$servidor = "localhost"; 	// Servidor por defecto (127.0.0.1)
$base_de_datos = "isad_db"; // Nombre de la base de datos
$usuario = "root";       	// Usuario por defecto
$password = "";          	// Contraseña por defecto


try {
    // Se crea la conexión usando PDO
    $conexion = new PDO("mysql:host=$servidor;dbname=$base_de_datos", $usuario, $password);
    
    // Se configura el modo de error de PDO para que lance excepciones
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch(PDOException $e) {
    // Si algo sale mal, se graba el error específico
    die("Error de conexión: " . $e->getMessage());
}
// Conexión con la base de datos exitosa.
?>