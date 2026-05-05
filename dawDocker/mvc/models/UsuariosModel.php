<?php
require_once "db.php";
require_once "Tarea.php";

class UsuariosModel {

	public function save($datos) {
    		$db = conectar();
    		$stmt = $db->prepare("
        		INSERT INTO usuarios (usuario, password, rol)
        		VALUES (:usuario, :contrasenya, :rol)
    		");
    		$password = password_hash($datos['contrasenya'], PASSWORD_DEFAULT);
    		$stmt->execute([
        		':usuario'    	=> $datos['textoUsuario'],
        		':contrasenya' 	=> $password,
        		':rol'    	=> $datos['rol']
    		]);
	}

}
