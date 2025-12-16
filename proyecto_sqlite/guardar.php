<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    $db = new SQLite3('usuarios.db');
    $db->busyTimeout(5000);
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}

$db->exec("CREATE TABLE IF NOT EXISTS usuarios (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nombre TEXT NOT NULL,
  correo TEXT UNIQUE NOT NULL,
  fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
)");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.html");
    exit;
}

$nombre = trim($_POST['nombre'] ?? '');
$correo = trim($_POST['correo'] ?? '');

$errores = [];

if (empty($nombre)) $errores[] = "El nombre es requerido";
if (empty($correo)) {
    $errores[] = "El correo es requerido";
} elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "El correo no es válido";
}

if (!empty($errores)) {
    echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><link rel="stylesheet" href="style.css"></head><body>';
    echo '<div class="container"><div class="main-card"><div class="alert alert-error"><h2>⚠️ Errores:</h2><ul>';
    foreach ($errores as $error) echo '<li>' . htmlspecialchars($error) . '</li>';
    echo '</ul></div><a href="index.html" class="link-primary">← Volver</a></div></div></body></html>';
    exit;
}

$stmt = $db->prepare('INSERT INTO usuarios (nombre, correo) VALUES (:nombre, :correo)');
$stmt->bindValue(':nombre', $nombre, SQLITE3_TEXT);
$stmt->bindValue(':correo', $correo, SQLITE3_TEXT);

$exito = false;
$mensaje = '';

try {
    if ($stmt->execute()) {
        $exito = true;
        $ultimoId = $db->lastInsertRowID();
        $mensaje = "✓ Usuario registrado con ID: $ultimoId";
    }
} catch (Exception $e) {
    $mensaje = strpos($e->getMessage(), 'UNIQUE') !== false 
        ? "El correo ya está registrado" 
        : "Error: " . $e->getMessage();
}

$db->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $exito ? 'Éxito' : 'Error' ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header-section">
            <h1><?= $exito ? '✓ Registro Exitoso' : '✗ Error' ?></h1>
        </div>
        <div class="main-card">
            <div class="alert <?= $exito ? 'alert-success' : 'alert-error' ?>">
                <h2><?= htmlspecialchars($mensaje) ?></h2>
                <?php if ($exito): ?>
                    <p style="margin-top: 15px;">
                        <strong>Nombre:</strong> <?= htmlspecialchars($nombre) ?><br>
                        <strong>Correo:</strong> <?= htmlspecialchars($correo) ?>
                    </p>
                <?php endif; ?>
            </div>
            <div style="padding: 20px; text-align: center;">
                <a href="index.html" class="link-primary">← Volver</a>
                <a href="usuarios.php" class="link-primary">Ver usuarios →</a>
            </div>
        </div>
    </div>
</body>
</html>