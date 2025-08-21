
<!DOCTYPE HTML>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingresos - OasisHotel</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: url('./imagen/fondobeige.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        #header-wrapper {
            background-color: #333;
            color: #fff;
            padding: 20px;
            text-align: center;
        }

        #header h1 img {
            max-width: 150px;
            height: auto;
            border-radius: 50%;
            border: 3px solid #fff;
            display: inline-block;
            vertical-align: middle;
        }

        .button.info {
            display: inline-block;
            padding: 10px 20px;
            margin: 10px;
            text-decoration: none;
            color: #fff;
            background-color: #4CAF50;
            border-radius: 5px;
        }

        .button.info:hover {
            background-color: #45a049;
        }
        .button.custom {
             display: inline-block;
            padding: 10px 20px;
            margin: 10px;
            text-decoration: none;
            color: #fff;
            background-color: #8B4513;
            border-radius: 5px;
    }

       .button.custom:hover {
             background-color: #A0522D;
     }

        #page-wrapper {
            margin: 20px;
            padding-bottom: 60px;
        }

        table {
            width: 80%;
            border-collapse: collapse;
            margin-top: 20px;
            color: #333;
            margin-left: auto;
            margin-right: auto;
        }

        th, td {
            border: 1px solid #666666;
            padding: 10px;
            text-align: center;
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        th {
            background-color: #000;
            color: #fff;
            text-align: right;
            padding-right: 10px;
        }

        td a {
            color: #333;
        }

        td a:hover {
            color: #45a049;
        }

        a {
            color: #fff;
        }

        a:hover {
            color: #45a049;
        }

        form {
            text-align: center;
            margin-top: 20px;
        }

        form label {
            display: block;
	    width: 30%;
	    margin: auto;
            margin-bottom: 5px;
            font-weight: bold;
            color: #fff;
            background-color: #333;
            padding: 5px;
            border-radius: 5px;
            text-align: left;
        }

       form div {
   	    margin-bottom: 10px;
	}

        form input {
            width: 30%;
            padding: 8px;
            box-sizing: border-box;
            margin-bottom: 10px;
        }

        h2 {
            color: #000;
            text-align: center;
        }

        #pie {
            background-color: #333;
            color: #fff;
            text-align: center;
            padding: 20px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
    </style>
    </style>
</head>

<?php
$servidor = "localhost:3306";
$usuario = "root";
$contraseña = "root";
$basededatos = "db_hotel";

$conexion =  mysqli_connect($servidor, $usuario, $contraseña, $basededatos);
if (!$conexion) {
    die("No hay conexión: " . mysqli_connect_error());
}


$fllegada = isset($_GET['fllegada']) ? utf8_decode($_GET['fllegada']) : '';
$fsalida = isset($_GET['fsalida']) ? utf8_decode($_GET['fsalida']) : '';


if (empty($fllegada) || empty($fsalida)) {
    die("Las fechas de llegada y salida son requeridas.");
}


$consulta = mysqli_prepare($conexion, "SELECT SUM(precio) AS total_ingresos FROM reserva WHERE fllegada >= ? AND fsalida <= ?");
mysqli_stmt_bind_param($consulta, 'ss', $fllegada, $fsalida);
mysqli_stmt_execute($consulta);

$resultado = mysqli_stmt_get_result($consulta);

if (!$resultado) {
    echo "Error en la consulta: " . mysqli_error($conexion);
    exit;
}

echo "<table>";
echo "<tr>";
echo "<th style='text-align: center;'>Fecha de Inicio</th>";
echo "<th style='text-align: center;'>Fecha de Fin</th>";
echo "<th style='text-align: center;'>Total de Ingresos</th>";
echo "</tr>";

while ($columna = mysqli_fetch_array($resultado)) {
    echo "<tr>";
    echo "<td>" . $fllegada . "</td>";
    echo "<td>" . $fsalida . "</td>";
    echo "<td>" . $columna['total_ingresos'] . "</td>";
    echo "</tr>";
}
echo "</table>";



mysqli_close($conexion);
?>



</html>