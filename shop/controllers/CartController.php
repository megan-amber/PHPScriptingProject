<?php
class CartController extends Controller
{
    //Builds line items and totals from cart, product info is read from database
    private function buildSummary() 
    {
        $productModel = $this->model('Product');
        $cartModel = $this->model('Cart');

        $items = [];
        $totalItems = 0;
        $subtotal = 0;

        foreach ($cartModel->getItems() as $productID => $quantity) {
            $product = $productModel->getById((string)$productID);

            //Skip anything that no longer exists or has no quantity
            if ($product === false || $quantity < 1) {
                continue;
            }

            $lineTotal = round($quantity * $product['productCost'], 2);

            $items[] = [
                'productID' => $product['productID'],
                'productName' => $product['productName'],
                'quantity' => $quantity,
                'unitPrice' => $product['productCost'],
                'lineTotal' => $lineTotal
            ];

            $totalItems += $quantity;
            $subtotal += $lineTotal;
        }

        $subtotal = round($subtotal, 2);
        $taxCost = round($subtotal * TAX_RATE, 2);
        $shippingCost = round($subtotal * SHIPPING_RATE, 2);
        $orderTotal = round($subtotal + $taxCost + $shippingCost, 2);

        return [
            'items' => $items,
            'totals' => [
                'totalItems' => $totalItems,
                'subtotal' => $subtotal,
                'taxCost' => $taxCost,
                'shippingCost' => $shippingCost,
                'orderTotal' => $orderTotal
            ]
        ];
    }

    public function index()
    {
        // Handle the quantity buttons (each row submits a form with POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productModel = $this->model('Product');
            $cartModel    = $this->model('Cart');

            $productID = isset($_POST['product_id']) ? $_POST['product_id'] : '';
            $action    = isset($_POST['action']) ? $_POST['action'] : '';

            // Only act on products that really exist in the database
            if ($productModel->getById($productID) !== false) {
                switch ($action) {
                    case 'increase':
                        $cartModel->increase($productID);
                        break;
                    case 'decrease':
                        $cartModel->decrease($productID);
                        break;
                    case 'remove':
                        $cartModel->remove($productID);
                        break;
                }
            }

            // Redirect so refreshing the page doesn't resubmit the form
            header('Location: index.php?page=cart');
            exit;
        }

        $summary = $this->buildSummary();

        $this->view('cart/index', [
            'title'  => 'Shopping Cart',
            'items'  => $summary['items'],
            'totals' => $summary['totals'],
        ]);
    }

    public function checkout()
    {
        //Only accept POST requests for checkout
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=cart');
            exit;
        }

        $summary = $this->buildSummary();

        //Nothing to order
        if (count($summary['items']) == 0) {
            header('Location: index.php?page=cart');
            exit;
        }

        //Create order and its items
        $orderModel = $this->model('Order');
        $orderID = $orderModel->create($summary['items'], $summary['totals']);

        if ($orderID === false) {
            die("Unable to save the order. Please go back and try again.");
        }

        //Clear cart and return to catalog
        $this->model('Cart')->clear();
        header('Location: index.php?page=products');
        exit;
    }
}
