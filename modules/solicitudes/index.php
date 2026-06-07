<?php
require_once __DIR__ . '/../../config/database.php';
$database = new Database();
$db = $database->getConnection();
$user_id = $_SESSION['user_id'];

$query = "SELECT id FROM estudiantes WHERE usuario_id = :user_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$estudiante = $stmt->fetch(PDO::FETCH_ASSOC);
$estudiante_id = $estudiante['id'];

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['crear_solicitud'])) {
    $tipo = $_POST['tipo'];
    $descripcion = $_POST['descripcion'];
    $query = "INSERT INTO solicitudes (estudiante_id, tipo_solicitud, descripcion) VALUES (:est_id, :tipo, :desc)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':est_id', $estudiante_id);
    $stmt->bindParam(':tipo', $tipo);
    $stmt->bindParam(':desc', $descripcion);
    if($stmt->execute()) {
        echo "<div class='alert alert-success'>Solicitud enviada correctamente.</div>";
    } else {
        echo "<div class='alert alert-danger'>Error al enviar solicitud.</div>";
    }
}

$query = "SELECT * FROM solicitudes WHERE estudiante_id = :est_id ORDER BY fecha_solicitud DESC";
$stmt = $db->prepare($query);
$stmt->bindParam(':est_id', $estudiante_id);
$stmt->execute();
$solicitudes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h3>Solicitudes Académicas</h3>

<div class="card mb-4">
    <div class="card-header">Nueva Solicitud</div>
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label>Tipo de Solicitud</label>
                <select name="tipo" class="form-select" required>
                    <option value="Cambio de carrera">Cambio de carrera</option>
                    <option value="Cambio de centro">Cambio de centro</option>
                    <option value="Certificación">Certificación</option>
                    <option value="Reposición de examen">Reposición de examen</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Descripción</label>
                <textarea name="descripcion" class="form-control" rows="3" required></textarea>
            </div>
            <button type="submit" name="crear_solicitud" class="btn btn-primary">Enviar Solicitud</button>
        </form>
    </div>
</div>

<h4>Mis Solicitudes</h4>
<table class="table table-bordered">
    <thead class="table-dark">
        <tr><th>Tipo</th><th>Descripción</th><th>Estado</th><th>Fecha</th></tr>
    </thead>
    <tbody>
        <?php foreach($solicitudes as $s): ?>
        <tr>
            <td><?= htmlspecialchars($s['tipo_solicitud']) ?></td>
            <td><?= htmlspecialchars($s['descripcion']) ?></td>
            <td><?= $s['estado'] ?></td>
            <td><?= $s['fecha_solicitud'] ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>