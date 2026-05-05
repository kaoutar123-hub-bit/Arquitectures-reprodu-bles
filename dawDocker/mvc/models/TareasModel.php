<?php
require_once "db.php";
require_once "Tarea.php";

class TareasModel {

	public function getAll() {
    	$db = conectar();
    	$stmt = $db->query("SELECT * FROM tareas ORDER BY id DESC");
    	$resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
    	$tareas = [];
    	foreach ($resultado as $fila) {
        	// cada fila de BD → objeto Tarea
        	$tareas[] = new Tarea($fila);
    	}
    	return $tareas;
    	}

	public function getById($id) {
    	$db = conectar();
    	$stmt = $db->prepare("SELECT * FROM tareas WHERE id = :id");
    	$stmt->execute([':id' => $id]);
    	$fila = $stmt->fetch(PDO::FETCH_ASSOC);
    	$tarea = new Tarea($fila);
    	return $tarea;
	}

	public function getByAutor($autor){
		//echo "antes";
		$db = conectar();
    	$stmt = $db->prepare("SELECT * FROM tareas WHERE autor = :autor");
    	$stmt->execute([':autor' => $autor]);
    	$resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
    	$tareasporAutor = [];
    	foreach ($resultado as $fila) {
			//echo "dentro";
        	$tareasporAutor[] = new Tarea($fila);
    	}
		//var_dump($tareasporAutor);
    	return $tareasporAutor;
	}

	public function save(Tarea $tarea) {
    	$db = conectar();
    	$stmt = $db->prepare("
        	INSERT INTO tareas (texto, estado, autor, tema, fecha, prioridad)
        	VALUES (:texto, :estado, :autor, :tema, :fecha, :prioridad)
    	");
    	$stmt->execute([
        	':texto'    	=> $tarea->texto,
        	':estado'   	=> $tarea->estado,
        	':autor'    	=> $tarea->autor,
        	':tema'     	=> $tarea->tema,
        	':fecha' 		=> $tarea->fecha,
			':prioridad'	=> $tarea->prioridad
    	]);
	}

	public function delete($id) {
	$db = conectar();
	$stmt = $db->prepare("DELETE FROM tareas WHERE id = :id");
	$stmt->execute([':id' => $id]);
	}
	
	public function update(Tarea $tarea) {
    	$db = conectar();
    	$stmt = $db->prepare("
        	UPDATE tareas
        	SET
            		texto  		= :texto,
            		estado 		= :estado,
            		autor  		= :autor,
            		tema   		= :tema,
            		fecha  		= :fecha,
					prioridad 	= :prioridad
        	WHERE 	id = :id
    	");
    	$stmt->execute([
        	':texto'    	=> $tarea->texto,
        	':estado'   	=> $tarea->estado,
        	':autor'    	=> $tarea->autor,
        	':tema'     	=> $tarea->tema,
        	':fecha' 		=> $tarea->fecha, 
        	':id' 			=> $tarea->id,
			':prioridad'	=> $tarea->prioridad
    	]);
	}

	public function complete(Tarea $tarea){
		$db = conectar();
    	$stmt = $db->prepare("
        	UPDATE tareas
        	SET
            	estado 	= :estado
        	WHERE 	id = :id
    	");
    	$stmt->execute([
        	':estado'   	=> 'finalizada',
        	':id' 			=> $tarea->id
    	]);
	}

}

?>
