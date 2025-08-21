<?php

$servidor = "localhost:3306";
$usuario = "root";
$contraseña = "root";
$basededatos = "db_hotel";



$conexion = mysqli_connect($servidor, $usuario,$contraseña,$basededatos) or die ("No se ha podido conectar al servidr de la base de datos");

if (!$conexion) {
	die("No se ha podido conectar a la base de datos db_hotel");
}


$idempleado = utf8_decode($_GET['idempleado']);



$db = mysqli_select_db( $conexion, $basededatos ) or die ( "No se ha podido conectar con la base de datos" );

$consulta = "DELETE FROM empleado WHERE idempleado = '$idempleado'";

$resultado = mysqli_query( $conexion, $consulta ) or die ( "Algo ha ido mal en la consulta");

if (!$resultado) {
   die('Error: ' . mysql_error());
}


header('Location: empleado.php');



?>
