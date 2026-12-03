<?php
class ProductController extends Controller
{
    public function index()
    {
        $productModel = $this->model('Product');
        $cartModel = $this->model('Cart');

        //Handle button clicks
        if($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            $productID = isset($_POST['product_id']) ? $_POST['product_id'] : '';
            $action = isset($_POST['action']) ? $_POST['action'] : '';

            //Only works on products that exist
            if ($productModel->getById($productID) !== false)
            {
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

            //Redirect to avoid form resubmission
            header("Location: index.php?page=products");
            exit;
        }

        $this->view('products/index', [
            'title' => 'Products',
            'products' => $productModel->getAll(),
            'cart' => $cartModel->getItems()
        ]);
    }
}