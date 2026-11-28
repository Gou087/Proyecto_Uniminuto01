<?php
require_once "models/Rol.php";
require_once "models/User.php";
class Users {
  public function main() {}
  
  // C: (Create). Registrar Usuario
  public function userRegister() {
    if ($_SERVER['REQUEST_METHOD'] == 'GET') {
      $roles = new Rol();
      $roles = $roles->read_roles();
      require_once "views/userRegister.view.php";
    }
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $rol = new Rol();
      $rol = $rol->getrol_bycode($_POST['rol_code']);

      $user = new User(
        null,
        $_POST['user_name'],
        $_POST['user_lastname'],
        $_POST['user_id'],
        $_POST['user_email'],
        $_POST['user_pass'],
        $_POST['user_state'],
        $rol
      );
      $user->create_user();
      header("Location: ?c=Users&a=getAllUsers");
    }
  }
  // R: (Read). Consultar Usuarios
  public function getAllUsers() {
    $state = ['Inactivo', 'Activo'];
    $users = new User;
    $users = $users->read_users();
    require_once "views/getAllUsers.view.php";
  }
  // R: (Read). Consultar un Rol
  public function getRolById() {
    $rol = new Rol();
    $rol = $rol->getrol_bycode($_GET['idRol']);
    require_once "views/getRolById.view.php";
  }
  // U: (Update). Actualizar Rol
  public function rolUpdate() {
    // Obtener el Rol por Id
    if ($_SERVER['REQUEST_METHOD'] == 'GET') {
      $rol = new Rol();
      $rol = $rol->getrol_bycode($_GET['idRol']);
      require_once "views/rolUpdate.view.php";
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      // Actualizar el rol
      $rolUpdate = new Rol;
      $rolUpdate->setRolCode($_POST['rol_code']);
      $rolUpdate->setRolName($_POST['rol_name']);
      $rolUpdate->update_rol();
      header("Location: ?c=Roles&a=getAllRoles");
    }
  }
  // D: (Delete). Elimnar Rol
  public function rolDelete() {
    $rol = new Rol;
    $rol->delete_rol($_GET['idRol']);
    header("Location: ?c=Roles&a=getAllRoles");
  }
}