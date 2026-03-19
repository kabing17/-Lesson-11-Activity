<?php
$basePath = dirname(__DIR__);
require_once $basePath . '/app/bootstrap.php';

$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
$baseUri = BASE_URI; // from config
$request = $baseUri && substr($uriPath, 0, strlen($baseUri)) === $baseUri ? substr($uriPath, strlen($baseUri)) : $uriPath;
$request = '/' . ltrim($request, '/');

$routes = [
  '/' => function() use ($conn) { $ctrl=new ProductController($conn); $ctrl->index(); },
  '/cart' => function() use ($conn) { $ctrl=new CartController($conn); $ctrl->view(); },
  '/cart/add' => function() use ($conn) { $ctrl=new CartController($conn); $ctrl->add(); },
  '/cart/remove' => function() use ($conn) { $ctrl=new CartController($conn); $ctrl->remove(); },
  '/checkout/process' => function() use ($conn) { $ctrl=new CheckoutController($conn); $ctrl->process(); },
  '/login' => function() use ($conn) {
    $ctrl = new AuthController($conn);
    if(($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') $ctrl->login();
    $ctrl->showLogin();
  },
  '/register' => function() use ($conn) {
    $ctrl = new AuthController($conn);
    if(($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') $ctrl->register();
    $ctrl->showRegister();
  },
  '/logout' => function() use ($conn) { $ctrl = new AuthController($conn); $ctrl->logout(); },
];

if(isset($routes[$request])){
  $routes[$request]();
  exit;
}

if(preg_match('#^/orders/success/(\d+)$#', $request, $m)){
  $ctrl = new OrderController($conn);
  $ctrl->success((int)$m[1]);
  exit;
}

if(preg_match('#^/orders/cancel/(\d+)$#', $request, $m)){
  $ctrl = new OrderController($conn);
  $ctrl->cancel((int)$m[1]);
  exit;
}

http_response_code(404);
echo "Page not found";
