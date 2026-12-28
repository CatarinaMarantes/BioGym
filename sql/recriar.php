<?php
// (Re)cria a base de dados a partir de create.sql e populate.sql. Só corre na linha de comandos:
//   docker exec -u www-data BioGym php /var/www/html/sql/recriar.php
// PHP_SAPI vale 'cli' quando o script é corrido no terminal; pelo browser, o script pára logo,
// para que um visitante não consiga apagar a base de dados do site.
if (PHP_SAPI !== 'cli') die('Acesso proibido.');

require_once __DIR__ . '/../database/init.php';

if (file_exists(DB_PATH)) unlink(DB_PATH); // apaga a base de dados antiga

$db = getDatabaseConnection(); // como o ficheiro foi apagado, cria a base de dados de novo

$stmt = $db->prepare('SELECT COUNT(*) AS total FROM Utilizador');
$stmt->execute();
echo 'Base de dados criada. Utilizadores: ' . $stmt->fetch()['total'] . "\n";
