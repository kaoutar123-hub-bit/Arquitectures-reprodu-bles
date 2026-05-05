<?php

class Validacion {

	public static function validarTarea($datos) {

    	$errores = [];

    	if (empty($_POST['texto'])) {
        	$errores[] = "El texto es obligatorio";
    	}

    	if (empty($_POST['tema'])) {
        	$errores[] = "El tema es obligatorio";
    	}
    	
    	if (empty($_POST['autor'])) {
        	$errores[] = "El autor es obligatorio";
    	}    	

    	if (!in_array($_POST['estado'], ['pendiente','iniciada','finalizada'])) {
        	$errores[] = "Estado no válido";
    	}

    	if (!empty($_POST['fecha'])) {
           // convertimos fecha_limite a objeto DateTime
        	$fecha = DateTime::createFromFormat('Y-m-d', $datos['fecha']);
           // si se crea, es que el formato es correcto
        	if (!$fecha) {
            	$errores[] = "Fecha límite incorrecta";
        	}
        	
    	}else{
    		$errores[]="Tiene que escoger la fecha límite";
    		
    	}

    	return $errores;
	}
	
	

}
?>
