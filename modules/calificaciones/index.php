<?php
require_once __DIR__ . '/../../config/database.php';
$database = new Database();
$db = $database->getConnection();
$user_id = $_SESSION['user_id'];

$query = "SELECT e.id FROM estudiantes e WHERE e.usuario_id = :user_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$estudiante = $stmt->fetch(PDO::FETCH_ASSOC);
$estudiante_id = $estudiante['id'];

$query = "SELECT c.nombre as clase, cal.parcial1, cal.parcial2, cal.parcial3, cal.nota_final
          FROM calificaciones cal
          JOIN matriculas m ON cal.matricula_id = m.id
          JOIN clases c ON m.clase_id = c.id
          WHERE m.estudiante_id = :est_id AND m.periodo = CONCAT(YEAR(CURDATE()), '-', IF(MONTH(CURDATE())>=8,2,1))";
$stmt = $db->prepare($query);
$stmt->bindParam(':est_id', $estudiante_id);
$stmt->execute();
$calificaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h3>Calificaciones del Período Actual</h3>
<table class="table table-bordered">
    <thead class="table-dark">
        <tr><th>Clase</th><th>Parcial I</th><th>Parcial II</th><th>Parcial III</th><th>Nota Final</th></tr>
    </thead>
    <tbody>
        <?php if(count($calificaciones)>0): ?>
            <?php foreach($calificaciones as $cal): ?>
            <tr>
                <td><?= htmlspecialchars($cal['clase']) ?></td>
                <td><?= $cal['parcial1'] ?></td>
                <td><?= $cal['parcial2'] ?></td>
                <td><?= $cal['parcial3'] ?></td>
                <td><strong><?= $cal['nota_final'] ?></strong></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5" class="text-center">No hay calificaciones registradas para el período actual.</td></tr>
        <?php endif; ?>
    </tbody>
</table>