<?PHP
	//Conexion a la base de datos
	$conexion=mysqli_connect("localhost", "root", "") or die("Fallo en establecimiento de la conexion");
	//Seleccion de la base de datos
	mysqli_select_db($conexion, "coversfeet") or die("Error en la seleccion de la base de datos");
?>
