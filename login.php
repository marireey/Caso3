<?php
    session_start();    
    if(isset($_SESSION["user"]) && isset($_SESSION["password"])) {
        if(isset($_COOKIE["user"]) && isset($_COOKIE["password"])) {
            setcookie("user", $_SESSION["user"], time()+180);
            setcookie("password", $_SESSION["password"], time()+180);
        }
        header("Location: panel.php");
    } else if(isset($_COOKIE["user"]) && isset($_COOKIE["password"])) {
        $_SESSION["user"] = $_COOKIE["user"];
        $_SESSION["password"] = $_COOKIE["password"];
        setcookie("user", $_COOKIE["user"], time()+180);
        setcookie("password", $_COOKIE["password"], time()+180);
        header("Location: panel.php");
    } else if(count($_POST)>0) {
        include "bdController.php";
        $query = "SELECT * FROM empleados WHERE usuario='".$_POST["user"]."' AND contra='".$_POST["password"]."';";
        $empleado = seleccionar(["localhost:3306","root","mar18","tienda"], $query);
        
        if(count($empleado)>0) {
            $_SESSION["user"] = $_POST["user"];
            $_SESSION["password"] = $_POST["password"];

            if(isset($_POST["recordar"])) {
                setcookie("user", $_POST["user"], time()+180);
                setcookie("password", $_POST["password"], time()+180);
            }

            header("Location: panel.php");
        } else {
            $_POST["error"] = "El usuario o la contraseña son inválidos";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body {
            font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;
            background-image: url("img/HUH.jpg");
        }
        h3 {
            margin-bottom: 5px;
        }
        .btn-verde {
            background-color: #7aff87ff;
            height: 35px;
            border-radius: 5px;
            padding-left: 10px;
            padding-right: 10px;
            border-color: black;
            border-width: 1px;
            border-style: solid;
            font-weight: bold;
            min-width: 100px;
        }
        .btn-verde:hover {
            background-color: #2fff43ff;
        }
        .error {
            color: red;
            margin-bottom: 0px;
        }
        #btn-acceder {
            margin-top: 25px;
        }
        #recordar {
            margin-bottom: 0px;
        }
        input[type="text"] {
            font-size: medium;
            border-radius: 5px;
            border-style: solid;
            border-color: black;
        }
        #contenedor {
            margin-top: 27vh;
            padding-top: 10px;
            padding-bottom: 30px;
            width: 300px;
            background-color: #96e2f7ff;
            border-radius: 15px;

        }
    </style>
</head>
<body>
    <center>
        <div id="contenedor">
            <h1>Log In</h1>
            <form action="login.php" method="POST">
                <h3>Usuario</h3>
                <input id="user" name="user" type="text" placeholder="Usuario" value="<?php isset($_POST["user"])? print($_POST["user"]) : "" ?>">
                <br>
                <h3>Contraseña</h3>
                <input id="password" name="password" type="text" placeholder="Contraseña" value="<?php isset($_POST["password"])? print($_POST["password"]) : "" ?>">
                <br>
                <p id="recordar"><input type="checkbox" name="recordar">Mantener sesión iniciada</p>
                <input class="btn-verde" id="btn-acceder" type="submit" value="Acceder">
                <?php isset($_POST["error"])? print("<h5 class='error'>".$_POST["error"]."</h6>") : ""; ?>
            </form>
        </div>
    </center>
</body>
</html>