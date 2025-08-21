

<!DOCTYPE HTML>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OasisHotel</title>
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
                        
                        <h1><a href="index.php" id="logo"><img src="./imagen/logo.jpg" alt="OasisHotel Logo"></a></h1>
                       
                        <a href="cliente.php" class="button info">Cliente</a>
                        <a href="reserva.php" class="button info">Reserva</a>
                        <a href="ingreso.php" class="button info">Ingreso</a>
                        <a href="habitacion.php" class="button info">Habitacion</a>
                        <a href="empleado.php" class="button info">Empleado</a>
                        <a href="servicio.php" class="button info">Servicio</a>
			<a href="logout.php" class="button custom">LOGOUT</a>
                    </div>
                </header>
            </div>
        </div>

       

    </div>
    <?php
    session_start();


    if(isset($_SESSION['active'])){
       $usuario=$_SESSION['active'];

    }
    else{
    echo '<script>
         alert("Por favor,debes iniciar sesion");
         window.location="login.php";
         </script>';
    session_destroy();

        
    }

?>

    <div id="pie">
        &copy; 2024 Islame Alkhafi - Todos los derechos reservados
    </div>
</body>

</html>