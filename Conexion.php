 <?php 
	error_reporting(E_ALL);
  ini_set('display_errors', 1);

	$conexion = mysqli_connect("sql211.infinityfree.com", "if0_40026135", "mochilatte", "if0_40026135_XXX", 3306);

	if(!$conexion)
	{
		die("Conexion fallida: " . mysqli_connect_error());
	}

	mysqli_set_charset($conexion, "utf8")
?>