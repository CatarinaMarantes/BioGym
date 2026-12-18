<?php
// Definições da aplicação, num só sítio (como includes/config.php do exemplo das aulas)

define('SITE_TITLE', 'BioGym');

// Base de dados (a pasta sql/ tem os scripts e o ficheiro da base de dados)
define('DB_PATH', __DIR__ . '/../sql/biogym.db');
define('SQL_CREATE', __DIR__ . '/../sql/create.sql');
define('SQL_POPULATE', __DIR__ . '/../sql/populate.sql');

// Fuso horário usado por date() e strtotime()
define('FUSO_HORARIO', 'Europe/Lisbon');

// Fotografias de perfil
define('FOTO_MAX_BYTES', 1000000); // 1 MB
define('FOTO_POR_OMISSAO', 'images/utilizadores/semFoto.jpg'); // para quem ainda não tem fotografia

// Parâmetros do cookie da sessão
// Local (Docker, HTTP): domain = '', secure = false, httponly = true
// Num servidor com HTTPS: secure = true
define('SESSION_COOKIE_LIFETIME', 0);   // 0 = o cookie dura até fechar o browser
define('SESSION_COOKIE_PATH', '/');
define('SESSION_COOKIE_DOMAIN', '');
define('SESSION_COOKIE_SECURE', false);
define('SESSION_COOKIE_HTTPONLY', true); // o JavaScript não consegue ler o cookie da sessão
