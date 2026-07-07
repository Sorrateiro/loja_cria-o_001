<?php
session_start();
require_once __DIR__ . '/../login/conexao.php';
$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $conn->prepare('UPDATE pedidos SET status = ? WHERE id = ?');
    $status = 'Entregue';
    $stmt->bind_param('si', $status, $id);
    $stmt->execute();
}
header('Location: admin.php');
exit;
