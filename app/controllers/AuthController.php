<?php
require_once dirname(__DIR__) . '/models/User.php';

class AuthController {
  private $userModel;
  public function __construct($conn){
    $this->userModel = new User($conn);
  }

  public function showLogin(){
    $title = 'Login';
    $error = $_SESSION['flash_error'] ?? null;
    unset($_SESSION['flash_error']);
    include dirname(__DIR__) . '/views/auth/login.php';
  }

  public function login(){
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    $user = $email !== '' ? $this->userModel->findByEmail($email) : null;
    if(!$user || !password_verify($password, (string)$user['password'])){
      $_SESSION['flash_error'] = 'Invalid email or password.';
      header('Location: ' . url('/login'));
      exit;
    }

    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['user_name'] = (string)$user['name'];
    header('Location: ' . url('/'));
    exit;
  }

  public function showRegister(){
    $title = 'Register';
    $error = $_SESSION['flash_error'] ?? null;
    unset($_SESSION['flash_error']);
    include dirname(__DIR__) . '/views/auth/register.php';
  }

  public function register(){
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if($name === '' || $email === '' || $password === ''){
      $_SESSION['flash_error'] = 'Please fill in all fields.';
      header('Location: ' . url('/register'));
      exit;
    }

    if($this->userModel->findByEmail($email)){
      $_SESSION['flash_error'] = 'Email is already registered.';
      header('Location: ' . url('/register'));
      exit;
    }

    $userId = $this->userModel->create($name, $email, $password);
    $_SESSION['user_id'] = $userId;
    $_SESSION['user_name'] = $name;
    header('Location: ' . url('/'));
    exit;
  }

  public function logout(){
    unset($_SESSION['user_id'], $_SESSION['user_name']);
    header('Location: ' . url('/login'));
    exit;
  }
}

