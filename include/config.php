<?php 
$databaseUrl = getenv('DATABASE_URL') ?: getenv('MYSQL_URL');
$database = $databaseUrl ? parse_url($databaseUrl) : [];
$isVercel = getenv('VERCEL') === '1';

define('DB_HOST', getenv('DB_HOST') ?: getenv('MYSQL_HOST') ?: ($database['host'] ?? ($isVercel ? '' : 'localhost')));
define('DB_PORT', getenv('DB_PORT') ?: getenv('MYSQL_PORT') ?: ($database['port'] ?? '3306'));
define('DB_USER', getenv('DB_USER') ?: getenv('MYSQL_USER') ?: (isset($database['user']) ? rawurldecode($database['user']) : 'root'));
define('DB_PASS', getenv('DB_PASS') ?: getenv('MYSQL_PASSWORD') ?: (isset($database['pass']) ? rawurldecode($database['pass']) : ''));
define('DB_NAME', getenv('DB_NAME') ?: getenv('MYSQL_DATABASE') ?: (isset($database['path']) ? ltrim($database['path'], '/') : 'empmsdb'));
// Establish database connection.
try
{
if (DB_HOST === '') {
exit('Database is not configured. Add DATABASE_URL or the DB_HOST, DB_PORT, DB_USER, DB_PASS, and DB_NAME variables in Vercel.');
}
$dbh = new PDO("mysql:host=".DB_HOST.";port=".DB_PORT.";dbname=".DB_NAME,DB_USER, DB_PASS,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8'"));
}
catch (PDOException $e)
{
exit("Error: " . $e->getMessage());
}
?>