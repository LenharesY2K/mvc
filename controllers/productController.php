<?php 

require_once __DIR__ . '/../model/product.php';

class productController {

    public function list() {

        if (!isset($_SESSION['user_id'])) {
            return []; 
        }

        $user_id = $_SESSION['user_id'];

        $products = product::getAll();
        return $products;
    }

}