<h3>Cambio de Clave del Correo Electrónico</h3>
<div class="alert alert-info">Simulación: Se ha enviado un enlace para restablecer la contraseña de su correo institucional a <?= $_SESSION['correo'] ?>.</div>
<form>
    <div class="mb-3"><label>Nueva contraseña de correo</label><input type="password" class="form-control" placeholder="(solo simulación)"></div>
    <button type="submit" class="btn btn-secondary" disabled>Enviar (simulado)</button>
</form>