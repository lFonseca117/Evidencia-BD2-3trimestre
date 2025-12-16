<?php
$db = new SQLite3('usuarios.db');
$id = $_GET['id'] ?? 0;

if ($id > 0) {
    $stmt = $db->prepare('DELETE FROM usuarios WHERE id = :id');
    $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
    $stmt->execute();
}

$db->close();
header("Location: usuarios.php");
exit;
?>