
<?php

$servidor = "localhost:3306";
$usuario = "root";
$contraseña = "root";
$basededatos = "db_hotel";

$conexion = mysqli_connect($servidor, $usuario, $contraseña, $basededatos) or die("No se ha podido conectar al servidor de la base de datos");

if (!$conexion) {
    die("No se ha podido conectar a la base de datos db_hotel");
}


$idcliente = isset($_GET['idcliente']) ? mysqli_real_escape_string($conexion, $_GET['idcliente']) : '';


if (empty($idcliente)) {
    die("Datos incompletos.");
}


mysqli_autocommit($conexion, false);


$consultaEliminarRelaciones = "DELETE FROM reserva_has_servicio WHERE Reserva_idReserva IN (SELECT idReserva FROM reserva WHERE Cliente_idcliente = '$idcliente')";
$resultadoEliminarRelaciones = mysqli_query($conexion, $consultaEliminarRelaciones);


$consultaReserva = "DELETE FROM reserva WHERE Cliente_idcliente = '$idcliente'";
$resultadoReserva = mysqli_query($conexion, $consultaReserva);


$consultaCliente = "DELETE FROM cliente WHERE idcliente = '$idcliente'";
$resultadoCliente = mysqli_query($conexion, $consultaCliente);

if ($resultadoEliminarRelaciones && $resultadoReserva && $resultadoCliente) {
    
    mysqli_commit($conexion);
    Header('Location: cliente.php');
} else {
    
    mysqli_rollback($conexion);
    die("Algo ha ido mal en la eliminación.");
}


mysqli_close($conexion);


?>

