<!DOCTYPE HTML>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
    <title>Lista de Clientes - OasisHotel</title>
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
        .boton-modificar {
         background-color: orange; 
         color: #ffffff; 
         padding: 5px 10px;
         text-decoration: none; 
         border-radius: 5px; 
}

        .boton-modificar:hover {
         background-color: darkorange; 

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
<body class="homepage is-preload">
    <div id="page-wrapper">

        
        <div id="header-wrapper">
            <div class="container">
               
                <header id="header">
                    <div class="inner">
                        
                        <h1><a href="index.php" id="logo"><img src="./imagen/logo.jpg" alt="OasisHotel Logo"></a></h1>
                       
                        <a href="cliente.php" class="button info">Cliente</a>
                        <a href="reserva.php" class="button info">Reserva</a>
                        <a href="ingreso.php" class="button info">Ingreso</a>
                        <a href="habitacion.php" class="button info">Habitacion</a>
                        <a href="empleado.php" class="button info">Empleado</a>
                        <a href="servicio.php" class="button info">Servicio</a>
                        <a href="logout.php" class="button custom">LOGOUT</a>
                    </div>
                    <h1>Lista de Habitaciones</h1>
                </header>
            </div>
        </div>

<?php
 
$servidor = "localhost:3306";
$usuario = "root";
$contraseña = "root";
$basededatos = "db_hotel";

$conexion =  mysqli_connect($servidor,$usuario,$contraseña,$basededatos);
if(!$conexion){
          die("No hay conexion: " .mysqli_connect_error());
}

$db =  mysqli_select_db($conexion,$basededatos ) or die ("Upps! No se ha podedio conectar a la bbdd.");

$consulta=mysqli_query($conexion, "SELECT * FROM habitacion");

if(!$consulta)
{
 echo mysqli_error($mysqli);
echo "error conxexion";
exit;
}

  echo "<table>";
          echo"<tr>";
          echo "<th style='text-align: center;'>Numero</th>";
          echo "<th style='text-align: center;'>Tipo</th>";
          echo "<th style='text-align: center;'>Estado</th>";
          echo "<th style='text-align: center;'>Capacidad</th>";
          echo "<th style='text-align: center;'>Caracteristicas</th>";
          echo "<th style='text-align: center;'>Modificar</th>";
          echo"</tr>";
 
  while ($columna = mysqli_fetch_array($consulta))
      {
         echo"<tr>";
         echo "<td>" . $columna['id_habitacion'] . "</td>";
         echo "<td>" . $columna['tipo'] . "</td>";
         echo "<td>" . $columna['estado'] . "</td>";
         echo "<td>" . $columna['capacidad'] . "</td>" ;
         echo "<td>" . $columna['caracteristicas'] . "</td>" ;
         echo "<td>" ;?>

      <a href="modificar_habitacion.php?id_habitacion=<?php echo $columna['id_habitacion'];?>" class="boton-modificar"><i>&#x21bb;</i></a>


<?php
       echo "</td>";
       echo"</tr>";
}
 echo "</table>";
?>

    <div id="pie">
        &copy; 2024 Islame Alkhafi - Todos los derechos reservados
    </div>
    </body>
    </html>