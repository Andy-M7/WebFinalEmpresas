<?php
header('Content-Type: application/json; charset=utf-8');
session_start();
require_once __DIR__ . '/../config/db.php';

function app_base_path(): string {
  $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
  $pos = strpos($path, '/php/');
  if ($pos !== false) return rtrim(substr($path, 0, $pos), '/') . '/';
  return '/';
}

$email = trim($_POST['email'] ?? '');
$pass  = $_POST['password'] ?? '';

if ($email === '' || $pass === '') {
  echo json_encode(['ok'=>false,'message'=>'Complete los campos.']); exit;
}

$sql = "SELECT u.id, u.email, u.password_hash, u.rol, u.empresa_id,
               e.slug, e.tipo, e.home_path
        FROM usuarios u
        JOIN empresas e ON e.id = u.empresa_id
        WHERE u.email = ? AND u.activo = 1
        LIMIT 1";

$stmt = $pdo->prepare($sql);
$stmt->execute([$email]);
$u = $stmt->fetch();

if (!$u || !password_verify($pass, $u['password_hash'])) {
  echo json_encode(['ok'=>false,'message'=>'Credenciales incorrectas.']); exit;
}

session_regenerate_id(true);

$_SESSION['user'] = [
  'id' => (int)$u['id'],
  'email' => $u['email'],
  'rol' => $u['rol'],
  'empresa_id' => (int)$u['empresa_id'],
  'empresa_slug' => $u['slug'],
  'empresa_tipo' => $u['tipo'],
];

$base = app_base_path();
echo json_encode(['ok'=>true,'redirect'=>$base . ltrim($u['home_path'], '/')]);
