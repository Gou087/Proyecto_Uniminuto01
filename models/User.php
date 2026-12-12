<?php
// require_once "models/Rol.php";
class User {
  // 1ra Parte: Atributos
  private $dbh;
  private $user_code;
  private $user_name;
  private $user_lastname;
  private $user_id;
  private $user_email;
  private $user_pass;
  private $user_state;
  private Rol $rol; // Relación con Rol

  // 2da Parte: Sobrecarga de Constructores
  public function __construct() {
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

  # Constructor: 00 parámetros
  public function __construct0() {
  }

  # Constructor: 02 parámetros. Iniciar Sesión
  public function __construct2($user_email, $user_pass) {
    $this->user_email = $user_email;
    $this->user_pass = $user_pass;
  }

  # Constructor: 08 parámetros
  public function __construct8($user_code, $user_name, $user_lastname, $user_id, $user_email, $user_pass, $user_state, Rol $rol) {
    $this->user_code = $user_code;
    $this->user_name = $user_name;
    $this->user_lastname = $user_lastname;
    $this->user_id = $user_id;
    $this->user_email = $user_email;
    $this->user_pass = $user_pass;
    $this->user_state = $user_state;
    $this->rol = $rol;
  }

  // 3ra Parte: Setters y Getters
  public function setUserCode($user_code) { $this->user_code = $user_code; }
  public function getUserCode() { return $this->user_code; }

  public function setUserName($user_name) { $this->user_name = $user_name; }
  public function getUserName() { return $this->user_name; }

  public function setUserLastName($user_lastname) { $this->user_lastname = $user_lastname; }
  public function getUserLastName() { return $this->user_lastname; }

  public function setUserId($user_id) { $this->user_id = $user_id; }
  public function getUserId() { return $this->user_id; }

  public function setUserEmail($user_email) { $this->user_email = $user_email; }
  public function getUserEmail() { return $this->user_email; }

  public function setUserPass($user_pass) { $this->user_pass = $user_pass; }
  public function getUserPass() { return $this->user_pass; }

  public function setUserState($user_state) { $this->user_state = $user_state; }
  public function getUserState() { return $this->user_state; }

  public function setRol(Rol $rol): void { $this->rol = $rol; }
  public function getRol(): Rol { return $this->rol; }

  // 4ta Parte: Métodos de Persistencia (CRUD)

  // C: (Create). Registrar Usuario
  public function create_user() {
    try {
      $sql = 'INSERT INTO USERS VALUES (
                :rolCode,
                :userCode,
                :userName,
                :userLastName,
                :userId,
                :userEmail,
                :userPass,
                :userState
              )';
      $stmt = $this->dbh->prepare($sql);
      $stmt->bindValue('rolCode', $this->getRol()->getRolCode());
      $stmt->bindValue('userCode', $this->getUserCode());
      $stmt->bindValue('userName', $this->getUserName());
      $stmt->bindValue('userLastName', $this->getUserLastName());
      $stmt->bindValue('userId', $this->getUserId());
      $stmt->bindValue('userEmail', $this->getUserEmail());
      $stmt->bindValue('userPass', sha1($this->getUserPass()));
      $stmt->bindValue('userState', $this->getUserState());
      $stmt->execute();
    } catch (Exception $e) {
      die($e->getMessage());
    }
  }

  // R: (Read). Consultar Usuarios
  public function read_users() {
    try {
      $userList = [];
      $stmt = $this->dbh->query('SELECT * FROM USERS');
      foreach ($stmt->fetchAll() as $user) {
        $rol = new Rol();
        $rol = $rol->getrol_bycode($user['rol_code']);

        $userObj = new User(
          $user['user_code'],
          $user['user_name'],
          $user['user_lastname'],
          $user['user_id'],
          $user['user_email'],
          $user['user_pass'],
          $user['user_state'],
          $rol
        );
        array_push($userList, $userObj);
      }
      return $userList;
    } catch (Exception $e) {
      die($e->getMessage());
    }
  }

  // R: (Read). Consultar un Usuario
  public function getuser_bycode($userCode) {
    try {
      $sql = 'SELECT * FROM USERS WHERE user_code = :userCode';
      $stmt = $this->dbh->prepare($sql);
      $stmt->bindValue('userCode', $userCode);
      $stmt->execute();
      $userDb = $stmt->fetch();
      if (!$userDb) {
        die('No existe un usuario con el código: ' . htmlspecialchars($userCode ?? ''));
      }
      $rol = new Rol();
      $rol = $rol->getrol_bycode($userDb['rol_code']);

      return new User(
        $userDb['user_code'],
        $userDb['user_name'],
        $userDb['user_lastname'],
        $userDb['user_id'],
        $userDb['user_email'],
        $userDb['user_pass'],
        $userDb['user_state'],
        $rol
      );
    } catch (Exception $e) {
      die($e->getMessage());
    }
  }

  // U: (Update). Actualizar Usuario
  public function update_user() {
    try {
      // La contraseña solo se cambia si se escribió una nueva
      $newPass = $this->getUserPass();
      $passSql = ($newPass !== null && $newPass !== '') ? ', user_pass = :userPass' : '';

      $sql = 'UPDATE USERS SET
                rol_code = :rolCode,
                user_name = :userName,
                user_lastname = :userLastName,
                user_id = :userId,
                user_email = :userEmail,
                user_state = :userState' . $passSql . '
              WHERE user_code = :userCode';
      $stmt = $this->dbh->prepare($sql);
      $stmt->bindValue('rolCode', $this->getRol()->getRolCode());
      $stmt->bindValue('userName', $this->getUserName());
      $stmt->bindValue('userLastName', $this->getUserLastName());
      $stmt->bindValue('userId', $this->getUserId());
      $stmt->bindValue('userEmail', $this->getUserEmail());
      $stmt->bindValue('userState', $this->getUserState());
      $stmt->bindValue('userCode', $this->getUserCode());
      if ($passSql !== '') {
        $stmt->bindValue('userPass', sha1($newPass));
      }
      $stmt->execute();
    } catch (Exception $e) {
      die($e->getMessage());
    }
  }

  // D: (Delete). Eliminar Usuario
  public function delete_user($userCode) {
    try {
      $sql = 'DELETE FROM USERS WHERE user_code = :userCode';
      $stmt = $this->dbh->prepare($sql);
      $stmt->bindValue('userCode', $userCode);
      $stmt->execute();
    } catch (Exception $e) {
      die($e->getMessage());
    }
  }
}
?>