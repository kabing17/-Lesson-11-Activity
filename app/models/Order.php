<?php
class Order {
  private $conn;
  public function __construct($conn){ $this->conn=$conn; }

  public function create($user_id,$total,$cart){
    $stmt=$this->conn->prepare("INSERT INTO orders (user_id,total_amount,payment_status) VALUES (?,?,?)");
    $status='pending'; $stmt->bind_param("ids",$user_id,$total,$status); $stmt->execute();
    $order_id=$stmt->insert_id;
    foreach($cart as $id=>$qty){
      $product=$this->conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
      $price=$product['price'];
      $stmt2=$this->conn->prepare("INSERT INTO order_items (order_id,product_id,quantity,price) VALUES (?,?,?,?)");
      $stmt2->bind_param("iiid",$order_id,$id,$qty,$price); $stmt2->execute();
    }
    return $order_id;
  }

  public function updatePaymentStatus($order_id,$status,$reference=''){
    $stmt=$this->conn->prepare("UPDATE orders SET payment_status=?, payment_reference=? WHERE id=?");
    $stmt->bind_param("ssi",$status,$reference,$order_id); $stmt->execute();
  }

  public function getById(int $orderId): ?array {
    $stmt = $this->conn->prepare("SELECT * FROM orders WHERE id=? LIMIT 1");
    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    return $row ?: null;
  }

  public function getItems(int $orderId): array {
    $stmt = $this->conn->prepare(
      "SELECT oi.product_id, oi.quantity, oi.price, p.name, p.image
       FROM order_items oi
       JOIN products p ON p.id = oi.product_id
       WHERE oi.order_id=?
       ORDER BY oi.id ASC"
    );
    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC) ?: [];
  }
}

