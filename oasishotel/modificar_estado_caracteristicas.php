
<?php

$servidor = "localhost:3306";
$usuario = "root";
$contraseña = "root";
$basededatos = "db_hotel";

$conexion = mysqli_connect($servidor, $usuario, $contraseña, $basededatos) or die("No se ha podido conectar al servidor de la base de datos");

if (!$conexion) {
    die("No se ha podido conectar a la base de datos db_hotel");
}


$id_habitacion = mysqli_real_escape_string($conexion, $_GET['id_habitacion']);
$estado = mysqli_real_escape_string($conexion, $_GET['estado']);
$caracteristicas = mysqli_real_escape_string($conexion, $_GET['caracteristicas']);

$db = mysqli_select_db($conexion, $basededatos) or die("No se ha podido conectar con la base de datos");

$consulta = "UPDATE habitacion SET estado = '$estado', caracteristicas = '$caracteristicas' WHERE id_habitacion = '$id_habitacion'";

$resultado = mysqli_query($conexion, $consulta) or die("Error en la modificación en la bbdd: " . mysqli_error($conexion));

header('Location: habitacion.php');

?>
