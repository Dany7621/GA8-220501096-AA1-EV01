<?php
    session_start();
	
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../index.html');
        exit();
    }
    require '../config/conexion.php';

    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $sql = "DELETE FROM facturas WHERE id = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$id]);
        header('Location: facturas.php?status=deleted');
    } else {
        header('Location: facturas.php?status=error');
    }
    exit();
?>
