<?php
require_once __DIR__ . '/../../config/database.php';
$db = (new Database())->getConnection();
$query = "SELECT c.nombre as carrera, COUNT(e.id) as total FROM estudiantes e JOIN carreras c ON e.carrera_id = c.id GROUP BY c.id";
$stmt = $db->query($query);
$censo = $stmt->fetchAll();
?>
<h3>Censo de Matrícula por Carrera</h3>
<table class="table table-bordered">
    <thead class="table-dark"><tr><th>Carrera</th><th>Total Estudiantes</th></tr></thead>
    <tbody>
        <?php foreach($censo as $fila): ?>
        <tr><td><?= $fila['carrera'] ?></td><td><?= $fila['total'] ?></td></tr>
        <?php endforeach; ?>
    </tbody>
</table>