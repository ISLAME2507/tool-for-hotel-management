   

        <?php
        session_start();

          $mensaje_error = '';
        if (!empty($_SESSION['active'])) {
            header('location: index.php');
        } else {
            if (!empty($_POST)) {
                $alert = '';
                if (empty($_POST['usuario']) || empty($_POST['clave'])) {
                    $mensaje_error = 'Ingrese usuario y contraseña';

                } else {
                    require_once "conexion.php";
                    $user = mysqli_real_escape_string($conexion, $_POST['usuario']);
                    $clave = mysqli_real_escape_string($conexion, $_POST['clave']);
                    $query = mysqli_query($conexion, "SELECT * FROM usuario WHERE correo = '$user' AND pass = '$clave'");
                    mysqli_close($conexion);
                    $resultado = mysqli_num_rows($query);
                    if ($resultado > 0) {
                        $dato = mysqli_fetch_array($query);
                        $_SESSION['active'] = true;
                        $_SESSION['cliente_id'] = $dato['id'];
                        $_SESSION['user'] = $dato['correo'];
                        if (headers_sent()) {
                        echo 'No se puede redirigir a la página principal porque los encabezados ya se han enviado';
                        } else {
                         header('Location: index.php');
                         exit();
                         }
                       
                    } else {
                        $mensaje_error = 'Correo o contraseña incorrecta';
                        echo '<div id="error-container" class="error-box visible">' . $mensaje_error . '</div>';
                    }
                }
            
            
        }
        }

        ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - OasisHotel</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: url('./imagen/fondo.jpg') no-repeat center center fixed;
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
        .error-box {
        display: none;
        background-color: #ffcccc;
        padding: 10px;
        border: 1px solid #ff6666;
        border-radius: 5px;
        margin-bottom: 10px;
    }
    #error-container {
    margin: 0 auto; /* Center the error-box */
    max-width: 400px; /* Set a maximum width */
}
.error-box.visible {
    display: block; /* Show the error-box when the .visible class is applied */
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
</head>

<body class="homepage is-preload">
    <div id="page-wrapper">

        
        <div id="header-wrapper">
            <div class="container">
                
                <header id="header">
                    <div class="inner">
                        
                        <h1><a href="index.php" id="logo"><img src="./imagen/logo.jpg" alt="OasisHotel Logo"></a></h1>
                        
                    </div>
                    <h1>Iniciar Sesión</h1>
                </header>
            </div>
        </div>

        <form name="frmContact" class="col-md-9 m-auto" method="post" action="" role="form">
            <div class="form-group mb-3">
                <label for="inputemail">Email</label>
                <input type="email" class="form-control mt-1" id="usuario" name="usuario" placeholder="Email" required>
                <span class="text-danger" id="errorEmail"></span>
            </div>
            <div class="mb-3">
                <label for="inputpassword">Password</label>
                <input type="password" class="form-control mt-1" id="clave" name="clave" placeholder="Password" required>
                <span class="text-danger" id="errorPassword"></span>
            </div>
        <div class="row">
    	    <div class="col text-end mt-2">
            	
            	<button type="submit" class="button info btn-lg px-3" onclick="validateForm()">Iniciar Sesión</button>
    	    </div>	
      	</div>
            <?php echo (isset($alert)) ? $alert : ''; ?>
        </form>


        <div id="pie">
            &copy; 2024 Islame Alkhafi - Todos los derechos reservados
        </div>
    </div>
</body>

</html>