<?php
session_start();
if (!isset($_SESSION['user'])) {
  header("Location: /"); exit;
}
?>
<!doctype html>
<html>
<head><title>Admin</title></head>
<body>
  <h1>Panel Administrativo</h1>
  <p>Bienvenido: <?=$_SESSION['user']['email']?></p>
  <a href="/php/auth/logout.php">Cerrar sesión</a>
</body>
</html>
