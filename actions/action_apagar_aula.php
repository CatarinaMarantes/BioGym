<?php
// O administrador apaga uma aula sem nenhuma inscrição
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/validacao.php';
require_once __DIR__ . '/../database/init.php';
require_once __DIR__ . '/../database/aula.php';

iniciarAction('ADMIN'); // só por POST, com token CSRF e papel de administrador

try {
    $db = getDatabaseConnection();
    // Lê o idAula por POST, tenta apagar a aula e guarda o erro (se houver)
    $erro = apagarAula($db, postInt('idAula'));
} catch (PDOException $e) {
    $erro = 'Não foi possível apagar a aula.';
}

terminar($erro, 'Aula apagada.', 'admin_aulas.php');
