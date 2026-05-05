<?php
require '../models/db.php';
$passwordObservador = password_hash("observador123", PASSWORD_DEFAULT);
/*$passwordAdmin = password_hash("admin123", PASSWORD_DEFAULT);
$passwordUser  = password_hash("user123", PASSWORD_DEFAULT);*/

$db = conectar();
    	$stmt = $db->prepare("
    	INSERT INTO usuarios (usuario, password, rol)
    	VALUES (:usuario, :password, :rol)");

$stmt->execute([
        	':usuario'    	=> 'observador',
        	':password'   	=> $passwordObservador,
        	':rol'    	=> 'observador'
    	]);
    	
/*$stmt->execute([
        	':usuario'    	=> 'admin',
        	':password'   	=> $passwordAdmin,
        	':rol'    	=> 'admin'
    	]);

$stmt->execute([
        	':usuario'    	=> 'user',
        	':password'   	=> $passwordUser,
        	':rol'    	=> 'user'
    	]);
    	*/
    	echo "Se ha hecho el Insert";
?>
