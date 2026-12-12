<?php
  require_once "models/Product.php";

  class Products{
    public function main(){}

    // Registrar Producto
    public function productRegister(){
      if ($_SERVER['REQUEST_METHOD'] == 'GET') {
        require_once "views/productRegister.view.php";
      }

      if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $product = new Product(null, $_POST['product_name']);
        $product->setCategoryCode(1); // categoría por defecto: debe existir en categories
        $product->create_product();
        header("Location: ?c=Products&a=getAllProducts");
      }
    }

    // Consultar Productos
    public function getAllProducts(){
      $products = new Product;
      $products = $products->read_products();
      require_once "views/getAllProducts.view.php";
    }

    // Consultar un Producto
    public function getProductById(){
      $product = new Product();
      $product = $product->getproduct_bycode($_GET['idProduct']);
      require_once "views/getProductById.view.php";
    }

    // Actualizar Producto
    public function productUpdate(){
      if ($_SERVER['REQUEST_METHOD'] == 'GET') {
        $product = new Product();
        $product = $product->getproduct_bycode($_GET['idProduct']);
        require_once "views/productsUpdated.view.php";
      }

      if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $productUpdate = new Product;
        $productUpdate->setProductCode($_POST['product_code']);
        $productUpdate->setProductName($_POST['product_name']);
        $productUpdate->update_product();
        header("Location: ?c=Products&a=getAllProducts");
      }
    }

    // Eliminar Producto
    public function productDelete(){
      $product = new Product;
      $product->delete_product($_GET['idProduct']);
      header("Location: ?c=Products&a=getAllProducts");
    }
  }
?>