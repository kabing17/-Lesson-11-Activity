<?php
require_once dirname(__DIR__) . '/models/Cart.php';
require_once dirname(__DIR__) . '/models/Product.php';

class CartController {
  private $cart;
  private $productModel;
  public function __construct($conn){ $this->cart=new Cart(); $this->productModel=new Product($conn); }
  public function add(){
    $productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $qty = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    if($productId > 0 && $qty > 0){
      $this->cart->add($productId, $qty);
    }
    header("Location: " . url('/cart'));
    exit;
  }
  public function remove(){
    $productId = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;
    if($productId > 0){
      $this->cart->remove($productId);
    }
    header("Location: " . url('/cart'));
    exit;
  }
  public function view(){
    $cart_items=$this->cart->getCart();
    $items = [];
    $total = 0.0;

    foreach($cart_items as $id=>$qty){
      $product = $this->productModel->getProductById((int)$id);
      if(!$product) continue;
      $price = (float)$product['price'];
      $quantity = (int)$qty;
      $subtotal = $price * $quantity;
      $total += $subtotal;
      $items[] = [
        'id' => (int)$id,
        'qty' => $quantity,
        'product' => $product,
        'subtotal' => $subtotal,
      ];
    }

    include dirname(__DIR__) . '/views/cart/cart.php';
  }
}

