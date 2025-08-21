<?php

$servidor = "localhost:3306";
$usuario = "root";
$contraseña = "root";
$basededatos = "db_hotel";



$conexion = mysqli_connect($servidor, $usuario,$contraseña,$basededatos) or die ("No se ha podido conectar al servidr de la base de datos");

if (!$conexion) {
	die("No se ha podido conectar a la base de datos db_hotel");
}


$idReserva = utf8_decode($_POST['idReserva']);
$fllegada = utf8_decode($_POST['fllegada']);
$fsalida = utf8_decode($_POST['fsalida']);
$numpersonas = utf8_decode($_POST['numpersonas']);
$precio = utf8_decode($_POST['precio']);
$habitacion = utf8_decode($_POST['habitacion_id_habitacion']);
$cliente = utf8_decode($_POST['Cliente_idcliente']);

$db = mysqli_select_db( $conexion, $basededatos ) or die ( "No se ha podido conectar con la base de datos de tienda de ropa" );

$consulta = "INSERT INTO reserva (idReserva,fllegada,fsalida,numpersonas,precio,habitacion_id_habitacion,Cliente_idcliente) VALUES ('$idReserva','$fllegada','$fsalida','$numpersonas','$precio','$habitacion','$cliente')"; 


$resultado = mysqli_query( $conexion, $consulta ) or die ( "Algo ha ido mal en la consulta");

if (!$resultado) {
   die('Error: ' . mysql_error());
}

header('Location: reserva.php');



?>