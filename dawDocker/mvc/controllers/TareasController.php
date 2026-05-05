<?php

//require_once "models/Tarea.php";	
require_once "models/Validacion.php";
require_once "models/TareasModel.php";
require_once "models/ACL.php";

class TareasController {

	public function index() {
		echo "<form method='POST' action='index.php?controller=Tareas&action=index'>";
		echo "<button name ='logout'>Log out</button>";
		echo "</form>";
		if (isset($_POST['logout'])){
			session_destroy();
			//header("Location: index.php");
		}
		
    	$tarea = new TareasModel();		
    	$tareas = $tarea->getAll();
    	require "views/tareas_listado.php";
	}

	public function crear() {
	if (!ACL::puede('tareas.crear')){
    	$_SESSION['error'] = "No tienes permisos para crear tareas";
    	header("Location: index.php");
    	exit;
    	}
    	if (isset($_POST['texto'])) {
    	

    	$datos = [
        	'texto'    	=> $_POST['texto'],
        	'estado'   	=> $_POST['estado'],
        	'autor'    	=> $_POST['autor'] ?: null,
        	'tema'     	=> $_POST['tema'],
        	'fecha'  	=> $_POST['fecha'], 
			'prioridad'	=> $_POST['prioridad']
    	];   
    	$errores = Validacion::validarTarea($datos);
    	if (!empty($errores)){
    		$_SESSION['error']= implode(', ', $errores);
    		header ("Location: index.php?controller=Tareas&action=crear");
    		//exit;
    	}
    	
    	
    	$tarea = new Tarea($datos);
	$model = new TareasModel();
	$model->save($tarea);
    	

    	header("Location: index.php?controller=Tareas&action=index");
    	exit;
	}

	require "views/tareas_crear.php";

	}

	public function ver() {
    	if (!isset($_GET['id'])) {
    	header("Location: index.php");
    	exit;
	}

	$modelo = new TareasModel();
	$tarea = $modelo->getById($_GET['id']);

	require "views/tareas_ver.php";

	}

	public function eliminar() {
    	if (!ACL::puede('tareas.eliminar')) {
    	$_SESSION['error'] = "No tienes permisos para eliminar tareas";
    	header("Location: index.php");
    	exit;
	}

	$tarea = new TareasModel();
	$tarea->delete($_GET['id']);
	
	$_SESSION['mensaje'] = "Tarea eliminada";

	header("Location: index.php");
	exit;

	}
	
	public function editar_form(){
	if (!isset($_GET['id']) ) {
    	header("Location: index.php");
    	exit;
	}else {
		if (!ACL::puede('tareas.editar')) {
		$_SESSION['error'] = "No tienes permisos para editar tareas";
    		header("Location: index.php");
    		exit;
	}
	$modelo = new TareasModel();
	$tarea = $modelo->getById($_GET['id']);

	require "views/tareas_editar.php";
	
	}
	}
	
	public function editar(){
	if (!isset($_POST['guardatarea'])) {
    	header("Location: index.php");
    	exit;
	}
	
	//echo "antes de asignar datos";
	$datos = [
		'id'		=> $_POST['id'],
        	'texto'    	=> $_POST['texto'],
        	'estado'   	=> $_POST['estado'],
        	'autor'    	=> $_POST['autor'] ?: null,
        	'tema'     	=> $_POST['tema'],
        	'fecha'  	=> $_POST['fecha'], 
			'prioridad'	=> $_POST['prioridad']
    	];  
    	$errores = Validacion::validarTarea($datos);
    	if (!empty($errores)){
    		$_SESSION['error']= implode(', ', $errores);
    		$id= $datos['id'];
    		header ("Location: index.php?controller=Tareas&action=editar_form&id=$id");
    		exit;
    	}
    	//echo "despues de asignar datos";
    	$tarea = new Tarea($datos);
	$model = new TareasModel();
	$model->update($tarea);
	//echo $datos['id'];
	header("Location: index.php");
	exit;
	
	}

	public function cambiarAFinalizada(){
		if (!ACL::puede('tareas.cambiarAFinalizada')) {
    	$_SESSION['error'] = "No tienes permisos para cambiar todas las tareas a acabadas";
    	header("Location: index.php");
    	exit;
		}

		$tarea = new TareasModel();		
    	$tareas = $tarea->getAll();
		foreach ($tareas as $t){
			if (($t->estado)=='iniciada'){
				$model = new TareasModel();
				$model->complete($t);
			}
		}

		header("Location: index.php");
		
	}

	public function filtroAutor(){
		if (!isset($_GET['autor']) ) {
    		header("Location: index.php");
    		exit;
		}
		$autor=$_GET['autor'];
		$modelo = new TareasModel();
		$tareasporAutor = $modelo->getByAutor($autor);
		
		require "views/tareas_por_autor.php";
	
	}

}




/*
class TareasController {	

    public function index() {	
        $tarea = new Tarea();		
        $tareas = $tarea->getAll();
        require "views/tareas_listado.php";
    }

public function crear() {

	if (!empty($_POST['texto'])) {

    	$datos = [
        	'texto'    	=> $_POST['texto'],
        	'estado'   	=> $_POST['estado'],
        	'autor'    	=> $_POST['autor'] ?: null,
        	'tema'     	=> $_POST['tema'],
        	'fecha_limite'  => $_POST['fecha_limite']
    	];   
    	$tarea = new Tarea($datos);

    	$tarea->save();

    	header("Location: index.php?controller=Tareas&action=index");
    	exit;
	}

	require "views/tareas_crear.php";
}
public function ver() {

	if (!isset($_GET['id'])) {
    	header("Location: index.php");
    	exit;
	}

	$modelo = new Tarea();
	$tarea = $modelo->getById($_GET['id']);

	require "views/tareas_ver.php";
}

public function eliminar() {

	if (!isset($_GET['id'])) {
    	header("Location: index.php");
    	exit;
	}

	$tarea = new Tarea();
	$tarea->delete($_GET['id']);

	header("Location: index.php");
	exit;
}

}*/

