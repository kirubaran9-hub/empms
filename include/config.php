<?php 
// Use Vercel environment variables when deployed, with local defaults.
define('DB_HOST', getenv('DB_HOST') ?: (getenv('VERCEL') ? '' : 'localhost'));
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'empmsdb');
// Establish database connection.
try
{
if (DB_HOST === '') {
exit('Database is not configured. Add DB_HOST, DB_PORT, DB_USER, DB_PASS, and DB_NAME in Vercel project settings.');
}
$dbh = new PDO("mysql:host=".DB_HOST.";port=".DB_PORT.";dbname=".DB_NAME,DB_USER, DB_PASS,array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8'"));
}
catch (PDOException $e)
{
exit("Error: " . $e->getMessage());
}
?>