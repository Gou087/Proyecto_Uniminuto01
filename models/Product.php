<?php
class Product {
  private $dbh;
  private $product_code;
  private $product_name;
  private $category_code;

  public function __construct(){
    try {
      $this->dbh = DataBase::connection();
      $a = func_get_args();
      $i = func_num_args();
      if (method_exists($this, $f = '__construct' . $i)) {
        call_user_func_array(array($this, $f), $a);
      }
    } catch (Exception $e) {
      die($e->getMessage());
    }
  }

  public function __construct0(){}

  public function __construct2($product_code, $product_name){
    $this->product_code = $product_code;
    $this->product_name = $product_name;
  }

  // Código del producto
  public function setProductCode($product_code){
    $this->product_code = $product_code;
  }
  public function getProductCode(){
    return $this->product_code;
  }

  // Nombre del producto
  public function setProductName($product_name){
    $this->product_name = $product_name;
  }
  public function getProductName(){
    return $this->product_name;
  }

  // Código de la categoría
  public function setCategoryCode($category_code){
    $this->category_code = $category_code;
  }
  public function getCategoryCode(){
    return $this->category_code;
  }

  // Registrar producto
  public function create_product(){
    try {
      $sql = 'INSERT INTO PRODUCTS (category_code, product_name)
              VALUES (:categoryCode, :productName)';
      $stmt = $this->dbh->prepare($sql);
      $stmt->bindValue('categoryCode', $this->getCategoryCode());
      $stmt->bindValue('productName', $this->getProductName());
      $stmt->execute();
      $this->setProductCode($this->dbh->lastInsertId());
    } catch (Exception $e) {
      die($e->getMessage());
    }
  }

  // Consultar productos
  public function read_products(){
    try {
      $productList = [];
      $stmt = $this->dbh->query('SELECT * FROM PRODUCTS');
      foreach ($stmt->fetchAll() as $product) {
        $productObj = new Product;
        $productObj->setProductCode($product['product_code']);
        $productObj->setProductName($product['product_name']);
        $productObj->setCategoryCode($product['category_code']);
        array_push($productList, $productObj);
      }
      return $productList;
    } catch (Exception $e) {
      die($e->getMessage());
    }
  }

  // Consultar un producto
  public function getproduct_bycode($productCode){
    try {
      $sql = 'SELECT * FROM PRODUCTS WHERE product_code = :productCode';
      $stmt = $this->dbh->prepare($sql);
      $stmt->bindValue('productCode', $productCode);
      $stmt->execute();
      $productDb = $stmt->fetch();
      $product = new Product;
      $product->setProductCode($productDb['product_code']);
      $product->setProductName($productDb['product_name']);
      $product->setCategoryCode($productDb['category_code']);
      return $product;
    } catch (Exception $e) {
      die($e->getMessage());
    }
  }

  // Actualizar producto
  public function update_product(){
    try {
      $sql = 'UPDATE PRODUCTS SET product_name = :productName
              WHERE product_code = :productCode';
      $stmt = $this->dbh->prepare($sql);
      $stmt->bindValue('productCode', $this->getProductCode());
      $stmt->bindValue('productName', $this->getProductName());
      $stmt->execute();
    } catch (Exception $e) {
      die($e->getMessage());
    }
  }

  // Eliminar producto
  public function delete_product($productCode){
    try {
      $sql = 'DELETE FROM PRODUCTS WHERE product_code = :productCode';
      $stmt = $this->dbh->prepare($sql);
      $stmt->bindValue('productCode', $productCode);
      $stmt->execute();
    } catch (Exception $e) {
      die($e->getMessage());
    }
  }
}
?>