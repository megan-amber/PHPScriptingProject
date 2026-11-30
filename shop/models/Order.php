<?php
class Order
{
    private $DBConnect;

    public function __construct()
    {
        $this->DBConnect = Database::connect();
    }

    // TODO: create($cartItems, $totals) -> insert into orders, then order_items
    //Makes a unique 6-char orderID 
    private function generateOrderID()
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        do {
            $orderID = '';
            for ($i = 0; $i < 6; $i++) {
                $orderID .= $chars[random_int(0, strlen($chars)-1)];
            }

            //Make sure it isn't already used
            $SQLString = "SELECT orderID FROM orders WHERE orderID = ?";
            $stmt = mysqli_prepare($this->DBConnect, $SQLString);
            mysqli_stmt_bind_param($stmt, 's', $orderID);
            mysqli_stmt_execute($stmt);
            $Result = mysqli_stmt_get_result($stmt);
            $exists = (mysqli_num_rows($Result)>0);
            mysqli_stmt_close($stmt);
        } while ($exists);

        return $orderID;
    }

    public function create($items, $totals)
    {
        $orderID = $this->generateOrderID();

        mysqli_begin_transaction($this->DBConnect);

        //Insert the order first (order_items has a foreign key to it)
        $SQLString = "INSERT INTO orders
                      (orderID, totalItems, subtotal, taxCost, shippingCost, orderTotal)
                      VALUES (?, ?, ?, ?, ?, ?)";
        $Stmt = mysqli_prepare($this->DBConnect, $SQLString);
        mysqli_stmt_bind_param($Stmt, 'sidddd',
            $orderID,
            $totals['totalItems'],
            $totals['subtotal'],
            $totals['taxCost'],
            $totals['shippingCost'],
            $totals['orderTotal']
        );
        if (!mysqli_stmt_execute($Stmt)) {
            mysqli_stmt_close($Stmt);
            mysqli_rollback($this->DBConnect);
            return false;
        }
        mysqli_stmt_close($Stmt);

        //Insert each item (orderItemID is AUTO_INCREMENT, so it's left out)
        $SQLString = "INSERT INTO order_items (orderID, productID, quantity, unitPrice)
                      VALUES (?, ?, ?, ?)";
        $Stmt = mysqli_prepare($this->DBConnect, $SQLString);
        foreach ($items as $item) {
            mysqli_stmt_bind_param($Stmt, 'ssid',
                $orderID,
                $item['productID'],
                $item['quantity'],
                $item['unitPrice']
            );
            if (!mysqli_stmt_execute($Stmt)) {
                mysqli_stmt_close($Stmt);
                mysqli_rollback($this->DBConnect);
                return false;
            }
        }
        mysqli_stmt_close($Stmt);

        mysqli_commit($this->DBConnect);
        return $orderID;
    }
    // READ: one order row, or false
    public function getOrder($orderID)
    {
        $SQLString = "SELECT * FROM orders WHERE orderID = ?";
        $Stmt = mysqli_prepare($this->DBConnect, $SQLString);
        mysqli_stmt_bind_param($Stmt, 's', $orderID);
        mysqli_stmt_execute($Stmt);
        $QueryResult = mysqli_stmt_get_result($Stmt);
        $Row = mysqli_fetch_assoc($QueryResult);
        mysqli_stmt_close($Stmt);
        return $Row ? $Row : false;
    }

    // READ: all item rows for an order
    public function getOrderItems($orderID)
    {
        $items = [];
        $SQLString = "SELECT * FROM order_items WHERE orderID = ?";
        $Stmt = mysqli_prepare($this->DBConnect, $SQLString);
        mysqli_stmt_bind_param($Stmt, 's', $orderID);
        mysqli_stmt_execute($Stmt);
        $QueryResult = mysqli_stmt_get_result($Stmt);
        while ($Row = mysqli_fetch_assoc($QueryResult)) {
            $items[] = $Row;
        }
        mysqli_stmt_close($Stmt);
        return $items;
    }

    // UPDATE: change the quantity on one order item. Returns true on success.
    public function updateItemQuantity($orderItemID, $quantity)
    {
        $SQLString = "UPDATE order_items SET quantity = ? WHERE orderItemID = ?";
        $Stmt = mysqli_prepare($this->DBConnect, $SQLString);
        mysqli_stmt_bind_param($Stmt, 'ii', $quantity, $orderItemID);
        $success = mysqli_stmt_execute($Stmt);
        mysqli_stmt_close($Stmt);
        return $success;
    }

    // DELETE: remove an order (its items are removed too by ON DELETE CASCADE)
    public function delete($orderID)
    {
        $SQLString = "DELETE FROM orders WHERE orderID = ?";
        $Stmt = mysqli_prepare($this->DBConnect, $SQLString);
        mysqli_stmt_bind_param($Stmt, 's', $orderID);
        mysqli_stmt_execute($Stmt);
        $deleted = (mysqli_stmt_affected_rows($Stmt) > 0);
        mysqli_stmt_close($Stmt);
        return $deleted;
    }
}

