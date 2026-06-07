<?php
require_once '../config/database.php';
$mensaje = '';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cuenta = $_POST['cuenta'];
    $email = $_POST['email'];
    $db = (new Database())->getConnection();
    $query = "SELECT u.id FROM usuarios u JOIN estudiantes e ON u.id = e.usuario_id WHERE u.numero_cuenta = :cuenta AND u.email = :email";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':cuenta', $cuenta);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    if($stmt->rowCount() == 1) {
        $temp_pass = password_hash('temp123', PASSWORD_DEFAULT);
        $update = "UPDATE usuarios SET password_hash = :pass WHERE numero_cuenta = :cuenta";
        $upd = $db->prepare($update);
        $upd->bindParam(':pass', $temp_pass);
        $upd->bindParam(':cuenta', $cuenta);
        $upd->execute();
        $mensaje = "<div class='alert alert-success'>Contraseña restablecida a: <strong>temp123</strong>. Inicie sesión y cámbiela.</div>";
    } else {
        $mensaje = "<div class='alert alert-danger'>Datos incorrectos.</div>";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Olvidé mi contraseña</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card mx-auto" style="max-width:400px">
        <div class="card-header bg-warning">Recuperar Contraseña</div>
        <div class="card-body">
            <?= $mensaje ?>
            <form method="POST">
                <div class="mb-3"><label>Número de Cuenta</label><input name="cuenta" class="form-control" required></div>
                <div class="mb-3"><label>Correo Electrónico</label><input type="email" name="email" class="form-control" required></div>
                <button type="submit" class="btn btn-primary">Restablecer</button>
                <a href="../index.php" class="btn btn-link">Volver al inicio</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>