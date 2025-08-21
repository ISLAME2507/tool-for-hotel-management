<!DOCTYPE HTML>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Reservas - OasisHotel</title>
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
        .boton-borrar {
  
         display: inline-block;
         padding: 5px 10px;
         background-color: #e74c3c; 
         color: #fff; 
         text-decoration: none;
         border-radius: 30px;
}

        .boton-borrar.cruz::before {
 
        content: '\2716'; 
        margin-right: 5px; 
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

        form div {
    	     margin-bottom: auto;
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

        form input {
            width: 30%;
            padding: 8px;
            box-sizing: border-box;
            margin-bottom: 10px;
        }

        form input[type="submit"] {
            background-color: #4CAF50;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        h2 {
            color: #000;
            text-align: center;
        }
        .boton-borrar {
         background-color: #ff0000; 
         color: #ffffff; 
         padding: 5px 10px; 
         text-decoration: none; 
         border-radius: 5px; 
}

        .boton-borrar:hover {
         background-color: #cc0000; }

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
</head>

<body class="homepage is-preload">
    <div id="page-wrapper">

        
        <div id="header-wrapper">
            <div class="container">
              
                <header id="header">
                    <div class="inner">
                        
                        <h1><a href="index.html" id="logo"><img src="./imagen/logo.jpg" alt="OasisHotel Logo"></a></h1>
                        
                        <a href="cliente.php" class="button info">Cliente</a>
                        <a href="reserva.php" class="button info">Reserva</a>
                        <a href="ingreso.php" class="button info">Ingreso</a>
                        <a href="habitacion.php" class="button info">Habitacion</a>
                        <a href="empleado.php" class="button info">Empleado</a>
                        <a href="servicio.php" class="button info">Servicio</a>
                        <a href="logout.php" class="button custom">LOGOUT</a>
                    </div>
                    <h1>Lista de Reservas</h1>
                </header>
            </div>
        </div>

        

        <form action="insertar_reserva.php" method="POST">
    <div>
        <label for="idReserva">Numero de Reserva:</label><br>
        <input type="text" id="idReserva" name="idReserva"><br>
    </div>

    <div>
        <label for="fllegada">Fecha de llegada:</label><br><br>
        <input type="text" id="fllegada" name="fllegada"><br><br>
    </div>

    <div>
        <label for="fsalida">Fecha de salida:</label><br>
        <input type="text" id="fsalida" name="fsalida"><br><br>
    </div>

    <div>
        <label for="numpersonas">Numero de personas:</label><br>
        <input type="text" id="numpersonas" name="numpersonas"><br><br>
    </div>

    <div>
        <label for="precio">Precio:</label><br>
        <input type="text" id="precio" name="precio"><br><br>
    </div>

    <div>
        <label for="habitacion_id_habitacion">Numero de la habitacion:</label><br>
        <input type="text" id="habitacion_id_habitacion" name="habitacion_id_habitacion"><br><br>
    </div>

    <div>
        <label for="Cliente_idcliente">DNI de cliente:</label><br>
        <input type="text" id="Cliente_idcliente" name="Cliente_idcliente"><br><br>
    </div>

    <input type="submit" value="Insertar" class="button info">
</form>
 

        <?php
            $servidor = "localhost:3306";
            $usuario = "root";
            $contraseña = "root";
            $basededatos = "db_hotel";

            $conexion =  mysqli_connect($servidor, $usuario, $contraseña, $basededatos);
            if (!$conexion) {
                die("No hay conexion: " . mysqli_connect_error());
            }

            $db =  mysqli_select_db($conexion, $basededatos) or die ("Upps! No se ha podedio conectar a la bbdd.");

            $consulta = mysqli_query($conexion, "SELECT * FROM reserva");

            if (!$consulta) {
                echo mysqli_error($mysqli);
                echo "error conxexion";
                exit;
            }

            echo "<table>";
            echo "<tr>";
            echo "<th style='text-align: center;'>Numero de Reserva</th>";
            echo "<th style='text-align: center;'>Fecha de llegada</th>";
            echo "<th style='text-align: center;'>Fecha de salida</th>";
            echo "<th style='text-align: center;'>Numero de personas</th>";
            echo "<th style='text-align: center;'>Precio</th>";
            echo "<th style='text-align: center;'>Numero de la habitacion</th>";
            echo "<th style='text-align: center;'>DNI de cliente</th>";
            echo "<th style='text-align: center;'>Borrar</th>";
            echo "</tr>";

            while ($columna = mysqli_fetch_array($consulta)) {
                echo "<tr>";
                echo "<td>" . $columna['idReserva'] . "</td>";
                echo "<td>" . $columna['fllegada'] . "</td>";
                echo "<td>" . $columna['fsalida'] . "</td>";
                echo "<td>" . $columna['numpersonas'] . "</td>";
                echo "<td>" . $columna['precio'] . "</td>" ;
                echo "<td>" . $columna['habitacion_id_habitacion'] . "</td>" ;
                echo "<td>" . $columna['Cliente_idcliente'] . "</td>" ;
                echo "<td>";
            ?>
            
            <a href="borrar_reserva.php?idReserva=<?php echo $columna['idReserva'];?>" class="boton-borrar cruz"><i></i></a>
            <?php
            echo "</td>";
            echo "</tr>";
        }
        echo "</table>";
        ?>

    </div>

    
    <div id="pie">
        &copy; 2024 Islame Alkhafi - Todos los derechos reservados
    </div>
</body>
</html>
