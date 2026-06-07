<?php
require_once __DIR__ . '/../../config/database.php';
$database = new Database();
$db = $database->getConnection();
$user_id = $_SESSION['user_id'];

// Obtener id del estudiante
$query = "SELECT id FROM estudiantes WHERE usuario_id = :user_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();
$estudiante = $stmt->fetch(PDO::FETCH_ASSOC);
$estudiante_id = $estudiante['id'];

// Procesar matrícula o cancelación
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['matricular'])) {
        $clase_id = $_POST['clase_id'];
        $periodo = date('Y') . '-' . (date('m') >= 8 ? '2' : '1');
        $fecha = date('Y-m-d');
        $query = "INSERT INTO matriculas (estudiante_id, clase_id, periodo, fecha_matricula, estado) VALUES (:est_id, :clase_id, :periodo, :fecha, 'activa')";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':est_id', $estudiante_id);
        $stmt->bindParam(':clase_id', $clase_id);
        $stmt->bindParam(':periodo', $periodo);
        $stmt->bindParam(':fecha', $fecha);
        if($stmt->execute()) {
            echo "<div class='alert alert-success'>Clase matriculada exitosamente.</div>";
        } else {
            echo "<div class='alert alert-danger'>Error al matricular.</div>";
        }
    } elseif(isset($_POST['cancelar'])) {
        $matricula_id = $_POST['matricula_id'];
        $query = "UPDATE matriculas SET estado = 'cancelada' WHERE id = :mat_id AND estudiante_id = :est_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':mat_id', $matricula_id);
        $stmt->bindParam(':est_id', $estudiante_id);
        if($stmt->execute()) {
            echo "<div class='alert alert-warning'>Matrícula cancelada.</div>";
        }
    }
}

// Clases disponibles
$query_clases = "SELECT c.id, c.codigo, c.nombre, c.cupos, c.horario, c.docente, 
                (SELECT COUNT(*) FROM matriculas WHERE clase_id = c.id AND estado='activa') as matriculados
                FROM clases c";
$stmt_clases = $db->prepare($query_clases);
$stmt_clases->execute();
$clases = $stmt_clases->fetchAll(PDO::FETCH_ASSOC);

// Matrículas actuales del estudiante
$query_mis = "SELECT m.id as matricula_id, c.codigo, c.nombre, c.horario, c.docente 
              FROM matriculas m JOIN clases c ON m.clase_id = c.id 
              WHERE m.estudiante_id = :est_id AND m.estado = 'activa'";
$stmt_mis = $db->prepare($query_mis);
$stmt_mis->bindParam(':est_id', $estudiante_id);
$stmt_mis->execute();
$mis_clases = $stmt_mis->fetchAll(PDO::FETCH_ASSOC);
?>

<h3>Gestión de Matrícula</h3>

<div class="row">
    <div class="col-md-6">
        <h4>Clases Disponibles</h4>
        <table class="table table-sm table-bordered">
            <thead class="table-secondary">
                <tr><th>Código</th><th>Clase</th><th>Cupos</th><th>Horario</th><th>Docente</th><th>Acción</th></tr>
            </thead>
            <tbody>
                <?php foreach($clases as $clase): 
                    $cupos_libres = $clase['cupos'] - $clase['matriculados'];
                ?>
                <tr>
                    <td><?= htmlspecialchars($clase['codigo']) ?></td>
                    <td><?= htmlspecialchars($clase['nombre']) ?></td>
                    <td><?= $cupos_libres ?>/<?= $clase['cupos'] ?></td>
                    <td><?= htmlspecialchars($clase['horario']) ?></td>
                    <td><?= htmlspecialchars($clase['docente']) ?></td>
                    <td>
                        <form method="POST">
                            <input type="hidden" name="clase_id" value="<?= $clase['id'] ?>">
                            <button type="submit" name="matricular" class="btn btn-sm btn-success" <?= $cupos_libres <= 0 ? 'disabled' : '' ?>>Matricular</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="col-md-6">
        <h4>Mis Clases Actuales</h4>
        <table class="table table-sm table-bordered">
            <thead class="table-secondary">
                <tr><th>Código</th><th>Clase</th><th>Horario</th><th>Docente</th><th>Cancelar</th></tr>
            </thead>
            <tbody>
                <?php foreach($mis_clases as $mc): ?>
                <tr>
                    <td><?= htmlspecialchars($mc['codigo']) ?></td>
                    <td><?= htmlspecialchars($mc['nombre']) ?></td>
                    <td><?= htmlspecialchars($mc['horario']) ?></td>
                    <td><?= htmlspecialchars($mc['docente']) ?></td>
                    <td>
                        <form method="POST">
                            <input type="hidden" name="matricula_id" value="<?= $mc['matricula_id'] ?>">
                            <button type="submit" name="cancelar" class="btn btn-sm btn-danger">Cancelar</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>