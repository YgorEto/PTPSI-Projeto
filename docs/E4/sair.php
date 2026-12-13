<?php
// Termina a sessão e volta ao login certo (condutor ou admin)
session_start();

// o link do admin traz ?de=admin (serve enquanto ainda não há login a sério)
$era_admin = ($_SESSION['perfil'] ?? '') === 'administrador' || ($_GET['de'] ?? '') === 'admin';

$_SESSION = [];
session_destroy();

if ($era_admin) {
    header('Location: /admin/login.php');
} else {
    header('Location: /condutor/login.php');
}
exit;
