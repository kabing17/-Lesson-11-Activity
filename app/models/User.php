<?php
class User {
  private $conn;
  public function __construct($conn){ $this->conn = $conn; }

  public function findByEmail(string $email): ?array {
    $stmt = $this->conn->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    return $row ?: null;
  }

  public function create(string $name, string $email, string $password): int {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $this->conn->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
    $stmt->bind_param("sss", $name, $email, $hash);
    $stmt->execute();
    return (int)$stmt->insert_id;
  }
}

