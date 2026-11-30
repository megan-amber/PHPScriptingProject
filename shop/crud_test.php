<?php
// TEMPORARY test file - delete before final submission
require_once 'config/config.php';
require_once 'core/Database.php';
require_once 'models/Product.php';
require_once 'models/Order.php';

$productModel = new Product();
$orderModel = new Order();

//READ products
$products = $productModel->getAll();
echo "<h3>READ: all products</h3><pre>";
print_r($products);
echo "</pre>";
if (count($products) == 0) {
    die("<p>Add sample products first.</p>");
}
$first = $products[0];

echo "<h3>READ: one product</h3><pre>";
print_r($productModel->getById($first['productID']));
echo "</pre>";
echo "<p>Bad ID returns: ";
var_dump($productModel->getById('NOPE'));
echo "</p>";

//CREATE an order
$quantity = 2;
$subtotal = round($quantity * $first['productCost'], 2);
$tax = round($subtotal * TAX_RATE, 2);
$shipping = round($subtotal * SHIPPING_RATE, 2);

$items = [[
    'productID' => $first['productID'],
    'quantity'  => $quantity,
    'unitPrice' => $first['productCost']
]];
$totals = [
    'totalItems'   => $quantity,
    'subtotal'     => $subtotal,
    'taxCost'      => $tax,
    'shippingCost' => $shipping,
    'orderTotal'   => round($subtotal + $tax + $shipping, 2)
];

$orderID = $orderModel->create($items, $totals);
if ($orderID === false) {
    die("<p>CREATE failed.</p>");
}
echo "<h3>CREATE: new order $orderID</h3>";

//READ the order back
echo "<pre>";
print_r($orderModel->getOrder($orderID));
print_r($orderModel->getOrderItems($orderID));
echo "</pre>";

//UPDATE the item quantity
$orderItems = $orderModel->getOrderItems($orderID);
$orderModel->updateItemQuantity($orderItems[0]['orderItemID'], 5);
echo "<h3>UPDATE: quantity changed to 5</h3><pre>";
print_r($orderModel->getOrderItems($orderID));
echo "</pre>";

//DELETE the order
$orderModel->delete($orderID);
echo "<h3>DELETE: order removed</h3>";
var_dump($orderModel->getOrder($orderID));