<?php
class Product {
  private $dbh;
private $category_code; 
private $product_name;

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

  # Constructor: Objeto 02 parametros
  public function __construct2($product_code, $product_name){
    $this->product_code = $product_code;
    $this->product_name = $product_name;
  }
public function setCategoryCode($category_code){
  $this->category_code = $category_code;
}
public function getCategoryCode(){
  return $this->category_code;
}
  # Nombre Producto
  public function setProductName($product_name){
    $this->product_name = $product_name;
  }
  public function getProductName(){
    return $this->product_name;
  }
  // Metodos de Persistencia a la DB (CRUD)
  // C: (Create). Registrar Producto
public function create_product() {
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
  // R: (Read). Consultar Productos
  public function read_products() {
    try {
        $productList = [];
        $sql = 'SELECT * FROM PRODUCTS';
        $stmt = $this->dbh->query($sql);
        foreach ($stmt->fetchAll() as $product) {
            $productObj = new Product;
            $productObj->setProductCode($product['product_code']);
            $productObj->setProductName($product['product_name']);
            array_push($productList, $productObj);
        }
        return $productList;
    } catch (Exception $e) {
        die($e->getMessage());
    }
  }
  // R: (Read). Consultar un Producto
  public function getproduct_bycode($productCode){
    try {
      $sql = "SELECT * FROM PRODUCTS WHERE product_code=:productCode";
      $stmt = $this->dbh->prepare($sql);
      $stmt->bindValue('productCode', $productCode);
      $stmt->execute();
      $productDb = $stmt->fetch();
      $product = new Product;
      $product->setProductCode($productDb['product_code']);
      $product->setProductName($productDb['product_name']);
      return $product;
    } catch (Exception $e) {
      die($e->getMessage());
    }
  }
  // U: (Update). Actualizar Producto
  public function update_product(){
    try {
        $sql = 'UPDATE PRODUCTS SET
                    product_code = :productCode,
                    product_name = :productName
                WHERE product_code = :productCode';
        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue('productCode', $this->getProductCode());
        $stmt->bindValue('productName', $this->getProductName());
        $stmt->execute();
    } catch (Exception $e) {
        die($e->getMessage());
    }
  }
  // D: (Delete). Eliminar Producto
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