<?php
// php/auth/guard.php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

function app_base_path(): string {
  // /tuProyecto/empresas/fanny/site/index.php  ->  /tuProyecto/
  $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';

  foreach (['/empresas/', '/php/'] as $marker) {
    $pos = strpos($path, $marker);
    if ($pos !== false) {
      $base = substr($path, 0, $pos);
      return rtrim($base, '/') . '/';
    }
  }
  return '/';
}

function require_login(): void {
  if (empty($_SESSION['user']) || empty($_SESSION['user']['id'])) {
    http_response_code(401);
    header('Location: ' . app_base_path() . 'index.html');
    exit;
  }
}

function require_role(array $roles): void {
  require_login();
  $rol = $_SESSION['user']['rol'] ?? '';
  if (!in_array($rol, $roles, true)) {
    http_response_code(403);
    exit('Acceso denegado (rol).');
  }
}

function require_empresa_slug(string $slug): void {
  require_login();
  $empresaSlug = $_SESSION['user']['empresa_slug'] ?? '';
  if ($empresaSlug !== $slug) {
    http_response_code(403);
    exit('Acceso denegado (empresa).');
  }
}
