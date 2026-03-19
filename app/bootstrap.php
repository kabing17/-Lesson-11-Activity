<?php
// Central bootstrap: config + very small autoloading.
require_once dirname(__DIR__) . '/config/config.php';

spl_autoload_register(function($class){
  $base = dirname(__DIR__);
  $paths = [
    $base . '/app/models/' . $class . '.php',
    $base . '/app/controllers/' . $class . '.php',
  ];
  foreach($paths as $p){
    if(is_file($p)){
      require_once $p;
      return;
    }
  }
});

