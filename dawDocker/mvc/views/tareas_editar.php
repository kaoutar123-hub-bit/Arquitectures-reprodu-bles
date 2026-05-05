<h1>Editar tarea - kelkouri</h1>
<?php if (!empty($_SESSION['error'])): ?>
	<p class="error"><?= $_SESSION['error'] ?></p>
	<?php unset($_SESSION['error']); ?>
<?php endif; ?>

<form action="index.php?controller=Tareas&action=editar&id=<?= $tarea->id ?>" method="POST">
<input type ="hidden" name= "id" value ="<?= $tarea->id ?>">
Tarea: <input type="text" name="texto" value= "<?=htmlspecialchars($tarea->texto)?>"/><br/>
Estado: <select name="estado">
    	<option value="pendiente" <?= ($tarea->estado =='pendiente') ? 'selected' : ''?>>Pendiente</option>
    	<option value="iniciada" <?=($tarea->estado =='iniciada') ? 'selected' : ''?>>Iniciada</option>
    	<option value="finalizada" <?=($tarea->estado =='finalizada') ? 'selected' : ''?>>Finalizada</option>
	</select>
<!-- <input type="text" name="estado"  value= "<?=$tarea->estado?>"/><br/> -->
</br>
Autor: <input type="text" name="autor"  value= "<?=$tarea->autor ?? 'Personal'?>"/><br/>
Tema: <input type="text" name="tema"  value= "<?=$tarea->tema?>"/><br/>
fecha: <input type="date" name="fecha"  value= "<?=$tarea->fecha?>"/><br/>
Prioridad: <select name="prioridad">
    	<option value="1" <?= ($tarea->prioridad =='1') ? 'selected' : ''?>>1</option>
    	<option value="2" <?=($tarea->pioridad =='2') ? 'selected' : ''?>>2</option>
    	<option value="3" <?=($tarea->prioridad =='3') ? 'selected' : ''?>>3</option>
		<option value="4" <?=($tarea->prioridad =='4') ? 'selected' : ''?>>4</option>
		<option value="5" <?=($tarea->prioridad =='5') ? 'selected' : ''?>>5</option>
	</select>
<input type="submit" name="guardatarea" value="Actualizar" />
</form>
<a href="index.php?controller=Tareas&action=index">Volver atrás</a>
