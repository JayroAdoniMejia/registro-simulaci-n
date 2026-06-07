<?php
require_once __DIR__ . '/../../config/database.php';
$db = (new Database())->getConnection();
$user_id = $_SESSION['user_id'];
$query = "SELECT e.id FROM estudiantes e WHERE e.usuario_id = :uid";
$stmt = $db->prepare($query);
$stmt->bindParam(':uid', $user_id);
$stmt->execute();
$est = $stmt->fetch();
$est_id = $est['id'];

$query = "SELECT c.codigo, c.nombre, c.horario, c.docente FROM matriculas m JOIN clases c ON m.clase_id = c.id WHERE m.estudiante_id = :eid AND m.estado='activa'";
$stmt = $db->prepare($query);
$stmt->bindParam(':eid', $est_id);
$stmt->execute();
$horario = $stmt->fetchAll();
?>
<h3>Programación Académica Actual</h3>
<table class="table">
    <thead><tr><th>Código</th><th>Clase</th><th>Horario</th><th>Docente</th></tr></thead>
    <tbody>
        <?php foreach($horario as $h): ?>
        <tr><td><?= $h['codigo'] ?></td><td><?= $h['nombre'] ?></td><td><?= $h['horario'] ?></td><td><?= $h['docente'] ?></td></tr>
        <?php endforeach; ?>
    </tbody>
</table>