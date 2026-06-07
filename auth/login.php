<?php
session_start();
require_once '../config/database.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cuenta = trim($_POST['cuenta']);
    $password = $_POST['password'];
    
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "SELECT u.id, u.numero_cuenta, u.password_hash, u.tipo, e.nombre_completo, e.correo_institucional 
              FROM usuarios u 
              LEFT JOIN estudiantes e ON u.id = e.usuario_id 
              WHERE u.numero_cuenta = :cuenta";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':cuenta', $cuenta);
    $stmt->execute();
    
    if($stmt->rowCount() == 1) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if(password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['numero_cuenta'] = $user['numero_cuenta'];
            $_SESSION['tipo'] = $user['tipo'];
            $_SESSION['nombre_completo'] = $user['nombre_completo'];
            $_SESSION['correo'] = $user['correo_institucional'];
            header("Location: ../dashboard.php");
            exit();
        } else {
            header("Location: ../index.php?error=Contraseña incorrecta");
        }
    } else {
        header("Location: ../index.php?error=Número de cuenta no registrado");
    }
} else {
    header("Location: ../index.php");
}
?>