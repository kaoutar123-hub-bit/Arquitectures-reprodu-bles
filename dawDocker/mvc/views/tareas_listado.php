<h1>Lista de tareas - kelkouri</h1>

<?php if (!empty($_SESSION['mensaje'])): ?>
	<p class="ok"><?= $_SESSION['mensaje'] ?></p>
	<?php unset($_SESSION['mensaje']); ?>
<?php endif; ?>

<?php if (!empty($_SESSION['error'])): ?>
	<p class="error"><?= $_SESSION['error'] ?></p>
	<?php unset($_SESSION['error']); ?>
<?php endif; ?>


<ul>
<?php foreach ($tareas as $t): ?>
	<li>
    	<?= htmlspecialchars($t->texto) ?>  
    	(<?= $t->estado ?> – <a href="index.php?controller=Tareas&action=filtroAutor&autor=<?= $t->autor ?>"><?= $t->autor ?></a> – <?= $t->tema ?>)
		
    	<a href="index.php?controller=Tareas&action=eliminar&id=<?= $t->id ?>" onclick="return confirm('¿Seguro que quieres borrar esta tarea?')">Eliminar</a>
    	<a href="index.php?controller=Tareas&action=ver&id=<?= $t->id ?>">Ver detalles</a>
    	<a href="index.php?controller=Tareas&action=editar_form&id=<?= $t->id ?>">Editar</a>
	</li>
<?php endforeach; ?>
</ul>



</br>
</br>
<a href="index.php?controller=Tareas&action=cambiarAFinalizada">
	Cambiar las tareas iniciadas a Finalizadas
</a>
</br>
<a href="index.php?controller=Tareas&action=crear">
	Crear nueva tarea
</a>
</br>

<a href="index.php?controller=Usuarios&action=crearUsuario">
	Crear nuevo usuario
</a>

