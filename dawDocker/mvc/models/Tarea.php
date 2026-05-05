<?php

require_once "db.php";

class Tarea {

	public $id;
	public $texto;
	public $estado;
	public $autor;
	public $tema;
	public $fecha;
	public $prioridad;

	public function __construct($datos = []) {
    	$this->id       	= $datos['id'] ?? null;
    	$this->texto    	= $datos['texto'] ?? '';
    	$this->estado   	= $datos['estado'] ?? 'pendiente';
    	$this->autor    	= $datos['autor'] ?? null;
    	$this->tema     	= $datos['tema'] ?? '';
    	$this->fecha 		= $datos['fecha'] ?? null;
		$this->prioridad 	= $datos['prioridad'];
	}
}



/*
class Tarea {

    public $id;
    public $texto;
    public $estado;
    public $autor;
    public $tema;
    public $fecha;

    public function __construct($datos = []) {
    $this->id       	= $datos['id'] ?? null;
    $this->texto    	= $datos['texto'] ?? '';
    $this->estado   	= $datos['estado'] ?? 'pendiente';
    $this->autor    	= $datos['autor'] ?? null;
    $this->tema     	= $datos['tema'] ?? '';
    $this->fecha = $datos['fecha'] ?? null;
    }


    public function getAll() {
        $db = conectar();
        $stmt = $db->query("SELECT * FROM tareas ORDER BY id DESC");
        return $stmt->fetchAll();
    }

public function save() {
	$db = conectar();

	$sql = "INSERT INTO tareas
        	(texto, estado, autor, tema, fecha)
        	VALUES
        	(:texto, :estado, :autor, :tema, :fecha)";

	$stmt = $db->prepare($sql);

	$stmt->execute([
    	':texto'    	=> $this->texto,
    	':estado'   	=> $this->estado,
    	':autor'    	=> $this->autor,
    	':tema'     	=> $this->tema,
    	':fecha_limite' => $this->fecha
	]);
}

public function getById($id) {
	$db = conectar();

	$stmt = $db->prepare("SELECT * FROM tareas WHERE id = :id");
	$stmt->execute([':id' => $id]);

	$datos = $stmt->fetch();

	return $datos ? new Tarea((array) $datos) : null;
}

public function delete($id) {

	$db = conectar();

	$stmt = $db->prepare("DELETE FROM tareas WHERE id = :id");

	$stmt->execute([':id' => $id]);
}
}*/
