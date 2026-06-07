<?php
require_once __DIR__ . '/../../config/database.php';
$database = new Database();
$db = $database->getConnection();

$user_id = $_SESSION['user_id'];
$query = "SELECT e.id as estudiante_id FROM estudiantes e WHERE e.usuario_id = :user_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$estudiante = $stmt->fetch(PDO::FETCH_ASSOC);
$estudiante_id = $estudiante['estudiante_id'];

$query = "SELECT c.codigo, c.nombre as clase_nombre, c.uv, ha.periodo, ha.calificacion, ha.estado 
          FROM historial_academico ha
          JOIN clases c ON ha.clase_id = c.id
          WHERE ha.estudiante_id = :estudiante_id
          ORDER BY ha.periodo DESC";
$stmt = $db->prepare($query);
$stmt->bindParam(':estudiante_id', $estudiante_id);
$stmt->execute();
$historial = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<h3>Historial Académico</h3>
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr><th>Código</th><th>Clase</th><th>UV</th><th>Período</th><th>Calificación</th><th>Estado</th></tr>
    </thead>
    <tbody>
        <?php foreach($historial as $row): ?>
        <tr>
            <td><?= htmlspecialchars($row['codigo']) ?></td>
            <td><?= htmlspecialchars($row['clase_nombre']) ?></td>
            <td><?= $row['uv'] ?></td>
            <td><?= $row['periodo'] ?></td>
            <td><?= $row['calificacion'] ?></td>
            <td><?= $row['estado'] ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>