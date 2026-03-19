<?php
require_once dirname(__DIR__) . '/models/Cart.php';
require_once dirname(__DIR__) . '/models/Order.php';

class CheckoutController {
  private $conn;
  private $cart;
  private $order;
  public function __construct($conn){
    $this->conn = $conn;
    $this->cart=new Cart();
    $this->order=new Order($conn);
  }

  public function process(){
    $userId = (int)($_SESSION['user_id'] ?? 0);
    if($userId <= 0){
      $_SESSION['flash_error'] = 'Please login first to checkout.';
      header('Location: ' . url('/login'));
      exit;
    }
    $cart_items=$this->cart->getCart(); if(!$cart_items) die("Cart is empty");
    $total=0;
    $lineItems = [];
    $stmt = $this->conn->prepare("SELECT name, price FROM products WHERE id=?");
    foreach($cart_items as $id=>$qty){
      $pid = (int)$id;
      $quantity = max(1, (int)$qty);
      $stmt->bind_param("i",$pid);
      $stmt->execute();
      $res = $stmt->get_result()->fetch_assoc();
      if(!$res) continue;

      $name = (string)$res['name'];
      $price = (float)$res['price'];
      $total += $price * $quantity;

      $lineItems[] = [
        "name" => $name,
        "amount" => (int)round($price * 100),
        "currency" => "PHP",
        "quantity" => $quantity,
      ];
    }
    if($total <= 0){
      http_response_code(400);
      die("Invalid cart total.");
    }
    $order_id=$this->order->create($userId,$total,$cart_items);

    // PayMongo expects integer centavo amounts per line item.
    // Keep line items specific (product names) for better checkout UX.
    $data=["data"=>["attributes"=>[
      "line_items"=>$lineItems,
      "payment_method_types"=>["gcash","card"],
      "success_url"=>(($_SERVER['REQUEST_SCHEME'] ?? 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . url("/orders/success/$order_id")),
      "cancel_url"=>(($_SERVER['REQUEST_SCHEME'] ?? 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . url("/orders/cancel/$order_id"))
    ]]];

    $ch=curl_init();
    curl_setopt($ch,CURLOPT_URL,"https://api.paymongo.com/v1/checkout_sessions");
    curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
    curl_setopt($ch,CURLOPT_USERPWD,PAYMONGO_SECRET.":");
    curl_setopt($ch,CURLOPT_HTTPHEADER,["Content-Type: application/json"]);
    curl_setopt($ch,CURLOPT_POSTFIELDS,json_encode($data));
    $response=curl_exec($ch);
    $curlErr = curl_error($ch);
    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if($response === false){
      http_response_code(502);
      die("Payment gateway error: " . $curlErr);
    }

    $result=json_decode($response,true);
    $checkoutUrl = $result['data']['attributes']['checkout_url'] ?? null;
    if($httpCode < 200 || $httpCode >= 300 || !$checkoutUrl){
      http_response_code(502);
      $msg = $result['errors'][0]['detail'] ?? 'Unable to create checkout session.';
      die("PayMongo error: " . $msg);
    }

    header("Location: ".$checkoutUrl);
    exit;
  }
}

