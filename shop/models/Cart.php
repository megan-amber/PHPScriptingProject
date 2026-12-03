<?php
class Cart 
{
    public function __construct()
    {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    //Returns whole cart
    public function getItems()
    {
        return $_SESSION['cart'];
    }

    //Returns quantity of product or 0 if none
    public function getQuantity($productID)
    {
        if(isset($_SESSION['cart'][$productID])) {
            return $_SESSION['cart'][$productID];
        }
        return 0;
    }

    public function increase($productID)
    {
        $_SESSION['cart'][$productID] = $this->getQuantity($productID) + 1;
    }

    //When reaches 0, product removed from cart
    public function decrease($productID)
    {
        $newQuantity = $this->getQuantity($productID) - 1;
        if ($newQuantity > 0) {
            $_SESSION['cart'][$productID] = $newQuantity;
        } else {
            unset($_SESSION['cart'][$productID]);
        }
    }

    public function remove($productID) {
        unset($_SESSION['cart'][$productID]);
    }

    public function clear() {
        $_SESSION['cart'] = [];
    }
}