<?php
// Termina a sessão e volta ao login certo (condutor ou admin)
session_start();

$era_admin = ($_SESSION['perfil'] ?? '') === 'administrador';

$_SESSION = [];
session_destroy();

if ($era_admin) {
    header('Location: /admin/login.php');
} else {
    header('Location: /condutor/login.php');
}
exit;
