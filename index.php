<?php
session_start();
if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DIPP - UNAH | Sistema de Gestión Estudiantil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/custom.css">
    <style>
        /* Estilos personalizados para la paleta DIPP */
        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif;
        }
        .card-dipp {
            border: none;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            background: #ffffff;
        }
        .card-header-dipp {
            background-color: #003366;
            color: white;
            border-radius: 12px 12px 0 0 !important;
            padding: 1.2rem;
            text-align: center;
            border-bottom: none;
        }
        .card-header-dipp h3 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 600;
        }
        .card-header-dipp p {
            margin: 0;
            font-size: 0.9rem;
            opacity: 0.9;
        }
        .btn-dipp {
            background-color: #003366;
            border: none;
            padding: 10px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .btn-dipp:hover {
            background-color: #002244;
        }
        .form-label {
            font-weight: 500;
            color: #333;
        }
        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
            font-size: 0.9rem;
        }
        .link-dipp {
            color: #003366;
            text-decoration: none;
            font-weight: 500;
        }
        .link-dipp:hover {
            text-decoration: underline;
        }
        .footer-dipp {
            font-size: 0.75rem;
            text-align: center;
            margin-top: 2rem;
            color: #6c757d;
        }
        .logo-text {
            font-size: 0.9rem;
            font-weight: 600;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-6 col-lg-5">
                <div class="card-dipp">
                    <div class="card-header-dipp">
                        <h3>🏛️ Dirección de Ingreso Permanencia y Promoción</h3>
                        <p>DIPP - UNAH</p>
                    </div>
                    <div class="card-body p-4">
                        <?php if(isset($_GET['error'])): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
                        <?php endif; ?>
                        <form action="auth/login.php" method="POST">
                            <div class="mb-3">
                                <label for="cuenta" class="form-label">Número de Cuenta</label>
                                <input type="text" class="form-control" id="cuenta" name="cuenta" placeholder="Ej: 20210001" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Clave</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-dipp w-100">Ingresar</button>
                            <hr class="my-4">
                            <div class="d-grid gap-2">
                                <a href="auth/register.php" class="btn btn-outline-secondary">Crear expediente</a>
                                <a href="auth/forgot_password.php" class="link-dipp text-center small">¿Olvidó su contraseña?</a>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="footer-dipp">
                    <p>Si tiene problemas para ingresar, comuníquese al Tel: 2812-6862<br>Utilice navegadores Chrome o Edge para mejor experiencia.</p>
                    <p class="mt-2">🔒 Norton SECURED | gobernado por Windows</p>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>