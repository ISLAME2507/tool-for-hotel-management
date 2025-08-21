
<?php

$servidor = "localhost:3306";
$usuario = "root";
$contraseña = "root";
$basededatos = "db_hotel";

$conexion = mysqli_connect($servidor, $usuario, $contraseña, $basededatos) or die("No se ha podido conectar al servidor de la base de datos");

if (!$conexion) {
    die("No se ha podido conectar a la base de datos db_hotel");
}

$idReserva = utf8_decode($_GET['idReserva']);


$consultaEliminarRelaciones = "DELETE FROM reserva_has_servicio WHERE Reserva_idReserva = '$idReserva'";

$resultadoEliminarRelaciones = mysqli_query($conexion, $consultaEliminarRelaciones) or die("Algo ha ido mal al eliminar las relaciones");


$consultaEliminarReserva = "DELETE FROM reserva WHERE idReserva = '$idReserva'";

$resultadoEliminarReserva = mysqli_query($conexion, $consultaEliminarReserva) or die("Algo ha ido mal al eliminar la reserva");

Header('Location: reserva.php');

?>
