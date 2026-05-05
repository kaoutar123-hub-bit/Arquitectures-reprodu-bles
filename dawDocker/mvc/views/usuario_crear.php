<h1>Crear Usuario</h1>

<form action="index.php?controller=Usuarios&action=crearUsuario" method="POST">

	<input type="text" name="textoUsuario" placeholder="usuario">


	<input type="password" name="contrasenya" placeholder="contraseña">
	
	
	<select name="rol">
	<option value="observador">Observador</option>
    	<option value="admin">Admin</option>
    	<option value="user">User</option>
    	<option value="supervisor">Supervisor</option>
	</select>



	<button>Guardar</button>
</form>
