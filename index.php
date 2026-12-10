<?php
// Página inicial: leva ao login ou à dashboard
require_once __DIR__ . '/utils/session.php';

if (isset($_SESSION['id'])) {
    redirecionar('dashboard.php');
} else {
    redirecionar('login.php');
}
