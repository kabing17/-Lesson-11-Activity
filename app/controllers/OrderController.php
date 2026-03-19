<?php
require_once dirname(__DIR__) . '/models/Cart.php';
require_once dirname(__DIR__) . '/models/Order.php';

class OrderController {
  private $cart;
  private $order;
  public function __construct($conn){
    $this->cart=new Cart();
    $this->order=new Order($conn);
  }

  public function success($orderId){
    $orderId = (int)$orderId;
    $this->order->updatePaymentStatus($orderId, 'paid');
    $this->cart->clear();
    $order = $this->order->getById($orderId);
    $items = $this->order->getItems($orderId);
    $order_id = $orderId;
    include dirname(__DIR__) . '/views/orders/success.php';
  }

  public function cancel($orderId){
    $orderId = (int)$orderId;
    $this->order->updatePaymentStatus($orderId, 'failed');
    $order = $this->order->getById($orderId);
    $items = $this->order->getItems($orderId);
    $order_id = $orderId;
    include dirname(__DIR__) . '/views/orders/cancel.php';
  }
}

