<?php

require_once "models/UsuariosModel.php";
require_once "models/ACL.php";

class UsuariosController{
	
	public function crearUsuario(){
		if (!ACL::puede('usuario.crear')){
    			$_SESSION['error'] = "No tienes permisos para crear usuario";
    			header("Location: index.php");
    			exit;
    		}
    		if (!empty($_POST['textoUsuario'])) {
    			$datosUsuario = [
        			'textoUsuario'    	=> $_POST['textoUsuario'],
        			'contrasenya'   	=> $_POST['contrasenya'],
        			'rol'    		=> $_POST['rol']
    			];   
			$newUser = new UsuariosModel();
			$newUser->save($datosUsuario);
    			//$tarea->save();

    		header("Location: index.php?controller=Tareas&action=index");
    		exit;
		}
	
		require "views/usuario_crear.php";
    		
	}

}




?>
