<?php

$servidor = "localhost:3306";
$usuario = "root";
$contraseña = "root";
$basededatos = "db_hotel";



$conexion = mysqli_connect($servidor, $usuario,$contraseña,$basededatos) or die ("No se ha podido conectar al servidr de la base de datos");

if (!$conexion) {
	die("No se ha podido conectar a la base de datos db_hotel");
}


$idcliente = utf8_decode($_POST['idcliente']);
$nombre = utf8_decode($_POST['nombre']);
$telefono = utf8_decode($_POST['telefono']);
$correo = utf8_decode($_POST['correo']);
$nacionalidad = utf8_decode($_POST['nacionalidad']);



$db = mysqli_select_db( $conexion, $basededatos ) or die ( "No se ha podido conectar con la base de datos " );


$consulta = "INSERT INTO cliente (idcliente,nombre,telefono,correo,nacionalidad) VALUES ('$idcliente','$nombre','$telefono','$correo','$nacionalidad')"; 
 

$resultado = mysqli_query( $conexion, $consulta ) or die ( "Algo ha ido mal en la consulta");

if (!$resultado) {
   die('Error: ' . mysql_error());
}

header('Location: cliente.php');

?>