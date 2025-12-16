<?php
$db = new SQLite3('usuarios.db');
$result = $db->query('SELECT * FROM usuarios ORDER BY id DESC');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Usuarios</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header-section">
            <h1> Lista de Usuarios</h1>
        </div>
        <div class="main-card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetchArray(SQLITE3_ASSOC)): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['nombre']) ?></td>
                        <td><?= htmlspecialchars($row['correo']) ?></td>
                        <td>
                            <a href="editar.php?id=<?= $row['id'] ?>" class="link-primary">Editar</a> |
                            <a href="eliminar.php?id=<?= $row['id'] ?>" 
                               onclick="return confirm('¿Eliminar este usuario?')" 
                               class="link-primary" style="color: var(--danger);">Eliminar</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <div style="padding: 20px; text-align: center;">
                <a href="index.html" class="link-primary">← Volver al formulario</a>
            </div>
        </div>
    </div>
</body>
</html>