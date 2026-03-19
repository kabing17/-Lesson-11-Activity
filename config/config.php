<?php
session_start();

define('DB_HOST','localhost');
define('DB_USER','root');
define('DB_PASS','');
define('DB_NAME','online_store');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if($conn->connect_error) die("DB Connection failed: " . $conn->connect_error);

define('PAYMONGO_SECRET', "your_stripe_secret_here" ); // PayMongo test secret key

// Base URL helpers (works even if project is in a subfolder).
if(!defined('BASE_URI')){
  $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
  $baseUri = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
  define('BASE_URI', $baseUri === '/' ? '' : $baseUri);
}

if(!function_exists('url')){
  function url(string $path): string {
    $path = '/' . ltrim($path, '/');
    return BASE_URI . $path;
  }
}
?>