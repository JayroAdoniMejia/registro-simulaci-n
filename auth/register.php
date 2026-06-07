<?php
session_start();
require_once '../config/database.php';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cuenta = trim($_POST['cuenta']);
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $carrera_id = $_POST['carrera_id'];
    $fecha_nac = $_POST['fecha_nacimiento'];
    
    $db = (new Database())->getConnection();
    try {
        $db->beginTransaction();
        $query = "INSERT INTO usuarios (numero_cuenta, password_hash, email) VALUES (:cuenta, :pass, :email)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':cuenta', $cuenta);
        $stmt->bindParam(':pass', $password);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $usuario_id = $db->lastInsertId();
        
        $correo_inst = strtolower(str_replace(' ', '.', $nombre)) . '@universidad.edu';
        $query2 = "INSERT INTO estudiantes (usuario_id, nombre_completo, correo_institucional, carrera_id, fecha_nacimiento) VALUES (:uid, :nombre, :correo, :cid, :fecha)";
        $stmt2 = $db->prepare($query2);
        $stmt2->bindParam(':uid', $usuario_id);
        $stmt2->bindParam(':nombre', $nombre);
        $stmt2->bindParam(':correo', $correo_inst);
        $stmt2->bindParam(':cid', $carrera_id);
        $stmt2->bindParam(':fecha', $fecha_nac);
        $stmt2->execute();
        $db->commit();
        header("Location: ../index.php?success=Cuenta creada, ya puede iniciar sesión");
    } catch(Exception $e) {
        $db->rollBack();
        $error = "Error: " . $e->getMessage();
    }
}

// Obtener carreras para el select
$db = (new Database())->getConnection();
$carreras = $db->query("SELECT id, nombre FROM carreras")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Crear Expediente</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card mx-auto" style="max-width:500px">
        <div class="card-header bg-success text-white">Registro de Nuevo Estudiante</div>
        <div class="card-body">
            <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
            <form method="POST">
                <div class="mb-2"><label>Número de Cuenta</label><input name="cuenta" class="form-control" required></div>
                <div class="mb-2"><label>Nombre Completo</label><input name="nombre" class="form-control" required></div>
                <div class="mb-2"><label>Correo Personal</label><input type="email" name="email" class="form-control" required></div>
                <div class="mb-2"><label>Contraseña</label><input type="password" name="password" class="form-control" required></div>
                <div class="mb-2"><label>Carrera</label><select name="carrera_id" class="form-select"><?php foreach($carreras as $c): ?><option value="<?=$c['id']?>"><?=$c['nombre']?></option><?php endforeach; ?></select></div>
                <div class="mb-2"><label>Fecha Nacimiento</label><input type="date" name="fecha_nacimiento" class="form-control"></div>
                <button type="submit" class="btn btn-success">Crear Expediente</button>
                <a href="../index.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>