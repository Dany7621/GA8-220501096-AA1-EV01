<?php
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../index.html');
        exit();
    }
    require '../config/conexion.php';

    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $sql = "DELETE FROM clientes WHERE id = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$id]);
        header('Location: clientes.php?status=deleted');
    } else {
        header('Location: clientes.php?status=error');
    }
    exit();
?>
