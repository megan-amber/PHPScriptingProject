<?php
class Product
{
    private $DBConnect;

    public function __construct()
    {
        $this->DBConnect = Database::connect();
    }

    //READ Operations: Returns every product as an array of rows
    public function getAll()
    {
        $products = [];
        $sql = "SELECT productID, productName, productDescription, productCost
                FROM products";
        $result = mysqli_query($this->DBConnect, $sql);
        if(!$result) {
            die("Unable to retrieve products: " . mysqli_error($this->DBConnect));
        }
        while ($row = mysqli_fetch_assoc($result)) {
            $products[] = $row;
        }
        return $products;
    }

    //Returns one product row or false if ID doesn't exist
    public function getById($productID)
    {
        $SQLString = "SELECT productID, productName, productDescription, productCost
                      FROM products
                      WHERE productID = ?";
        $Stmt = mysqli_prepare($this->DBConnect, $SQLString);
        if (!$Stmt) {
            die("Unable to prepare statement: " . mysqli_error($this->DBConnect));
        }
        mysqli_stmt_bind_param($Stmt, 's', $productID);
        mysqli_stmt_execute($Stmt);
        $QueryResult = mysqli_stmt_get_result($Stmt);
        $Row = mysqli_fetch_assoc($QueryResult);
        mysqli_stmt_close($Stmt);

        return $Row ? $Row : false;
    }
}