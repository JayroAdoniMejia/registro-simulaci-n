<?php
require_once __DIR__ . '/../../config/database.php';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_pass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    $db = (new Database())->getConnection();
    $query = "UPDATE usuarios SET password_hash = :pass WHERE id = :uid";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':pass', $new_pass);
    $stmt->bindParam(':uid', $_SESSION['user_id']);
    if($stmt->execute()) echo "<div class='alert alert-success'>Contraseña actualizada.</div>";
    else echo "<div class='alert alert-danger'>Error.</div>";
}
?>
<h3>Cambio de Contraseña de Acceso</h3>
<form method="POST">
    <div class="mb-3"><label>Nueva Contraseña</label><input type="password" name="new_password" class="form-control" required></div>
    <button type="submit" class="btn btn-warning">Cambiar</button>
</form>