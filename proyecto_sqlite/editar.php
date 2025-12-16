<?php
$db = new SQLite3('usuarios.db');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];

    $stmt = $db->prepare('UPDATE usuarios SET nombre = :nombre, correo = :correo WHERE id = :id');
    $stmt->bindValue(':nombre', $nombre, SQLITE3_TEXT);
    $stmt->bindValue(':correo', $correo, SQLITE3_TEXT);
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $stmt->execute();

    header("Location: usuarios.php");
    exit;
}

$id = $_GET['id'];
$stmt = $db->prepare('SELECT * FROM usuarios WHERE id = :id');
$stmt->bindValue(':id', $id, SQLITE3_INTEGER);
$result = $stmt->execute();
$usuario = $result->fetchArray(SQLITE3_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header-section">
            <h1> Editar Usuario</h1>
        </div>
        <div class="main-card">
            <form method="POST" class="modern-form">
                <input type="hidden" name="id" value="<?= $usuario['id'] ?>">
                <div class="form-floating">
                    <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($usuario['nombre']) ?>" placeholder=" " required>
                    <label for="nombre">Nombre Completo</label>
                </div>
                <div class="form-floating">
                    <input type="email" id="correo" name="correo" value="<?= htmlspecialchars($usuario['correo']) ?>" placeholder=" " required>
                    <label for="correo">Correo Electrónico</label>
                </div>
                <button type="submit" class="btn-gradient"> Guardar Cambios</button>
            </form>
            <div style="padding: 0 30px 30px; text-align: center;">
                <a href="usuarios.php" class="link-primary">← Cancelar</a>
            </div>
        </div>
    </div>
</body>
</html>