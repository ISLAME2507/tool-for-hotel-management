<?php
$id_habitacion = utf8_decode($_GET['id_habitacion']);


$servidor = "localhost:3306";
$usuario = "root";
$contraseña = "root";
$basededatos = "db_hotel";

$conexion =  mysqli_connect($servidor,$usuario,$contraseña,$basededatos);
if(!$conexion){
          die("No hay conexion: " .mysqli_connect_error());
}
$db =  mysqli_select_db($conexion,$basededatos ) or die ("Upps! No se ha podedio conectar a la bbdd.");

$query = "SELECT * FROM habitacion WHERE id_habitacion = $id_habitacion";
$resultado = mysqli_query($conexion, $query);


if ($resultado) {
    $habitacion = mysqli_fetch_assoc($resultado);
} else {
    
    die("Error en la consulta: " . mysqli_error($conexion));
}


mysqli_close($conexion);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar</title>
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
            border: 1px solid #F5F5F5;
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
            padding: 50px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
    </style>
    </style>
</head>
<body>

<h1>Modificar Habitaciones</h1>


<table>
    <tr>
        <th>ID Habitacion</th>
        <th>Estado</th>
        <th>Caracteristicas</th>
    </tr>
    <tr>
        <td><?php echo $habitacion['id_habitacion']; ?></td>
        <td><?php echo $habitacion['estado']; ?></td>
        <td><?php echo $habitacion['caracteristicas']; ?></td>
    </tr>
</table>


<form action="modificar_estado_caracteristicas.php" method="GET">
    <label> Estado</label>
    <input type="hidden" name="id_habitacion" value="<?php echo $id_habitacion;?>"><br>
    <input type="text" name="estado" ><br>
    <label> Caracteristicas </label><br>
    <input type="text" name="caracteristicas" ><br>
    <input type="submit" value="Modificar"style="background-color: #FFA500; color: #fff; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">
</form>

<div id="pie">
    &copy; 2024 Islame Alkhafi - Todos los derechos reservados
</div>

</body>
</html>
