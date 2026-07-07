<?php
session_start();
require_once __DIR__ . '/../login/conexao.php';
$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $conn->prepare('DELETE FROM produtos WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
}
header('Location: admin.php');
exit;
