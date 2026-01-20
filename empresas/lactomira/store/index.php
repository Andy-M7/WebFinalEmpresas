<?php
require_once __DIR__ . '/../php/auth/guard.php';
require_login();
require_role(['admin','editor','viewer']); // según lo que permita esa pantalla
require_empresa_slug('lactomira');
?>

