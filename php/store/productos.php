<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

$empresa = $_GET['empresa'] ?? '';
if ($empresa === '') { echo json_encode([]); exit; }

// empresa = slug: "lm", "krisstelle", etc.
$sql = "SELECT p.id, p.nombre, p.precio, p.stock, p.descripcion
        FROM productos p
        INNER JOIN empresas e ON e.id = p.empresa_id
        WHERE e.slug = ?
        ORDER BY p.nombre ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$empresa]);

echo json_encode($stmt->fetchAll());
