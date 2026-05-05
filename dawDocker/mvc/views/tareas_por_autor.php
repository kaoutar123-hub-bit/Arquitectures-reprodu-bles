<h1>Lista de tareas del autor  <?= $_GET['autor'] ?></h1>

<?php if (!empty($_SESSION['mensaje'])): ?>
	<p class="ok"><?= $_SESSION['mensaje'] ?></p>
	<?php unset($_SESSION['mensaje']); ?>
<?php endif; ?>

<?php if (!empty($_SESSION['error'])): ?>
	<p class="error"><?= $_SESSION['error'] ?></p>
	<?php unset($_SESSION['error']); ?>
<?php endif; ?>

<ul>
    
<?php foreach ($tareasporAutor as $t): ?>
	<li>
    	<?= htmlspecialchars($t->texto) ?>  
    	(<?= $t->estado ?> – <a href="index.php?controller=Tareas&action=filtroAutor&autor=<?= $t->autor ?>"><?= $t->autor ?></a> – <?= $t->tema ?>)
		
	</li>
<?php endforeach; ?>
</ul>
<a href="index.php">Volver al listado</a>
