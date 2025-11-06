<?php
    include "bdController.php";
    session_start();
    $validSession = true;

    if(isset($_SESSION["user"]) && isset($_SESSION["password"])) {
        $query = "SELECT * FROM empleados WHERE usuario='".$_SESSION["user"]."' AND contra='".$_SESSION["password"]."';";
        $empleado = seleccionar(["localhost:3306","root","mar18","tienda"], $query);
        if(count($empleado)>0) {
            if(isset($_COOKIE["user"]) && isset($_COOKIE["password"])) {
                setcookie("user", $_SESSION["user"], time()+180);
                setcookie("password", $_SESSION["password"], time()+180);
            }
            echo "<h1>¡Bienvenido ".$_SESSION["user"]."! &#x1F6D2;</h1>";
        } else {
            $validSession = false;
        }
    }
    if(!$validSession && isset($_COOKIE["user"]) && isset($_COOKIE["password"])) {
        $query = "SELECT * FROM empleados WHERE usuario='".$_COOKIE["user"]."' AND contra='".$_COOKIE["password"]."';";
        $empleado = seleccionar(["localhost:3306","root","mar18","tienda"], $query);
        if(count($empleado)>0) {
            $_SESSION["user"] = $_COOKIE["user"];
            $_SESSION["password"] = $_COOKIE["password"];
            setcookie("user", $_COOKIE["user"], time()+180);
            setcookie("password", $_COOKIE["password"], time()+180);
            echo "<h1>Bienvenido ".$user."Cookie </h1>";
        } else {
            header("Location: login.php");
        }
    }

    $productos = seleccionar(["localhost:3306","root","mar18","tienda"],"SELECT * FROM productos");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel</title>
    <style>
        body {
            font-family: 'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;
        }
        .mod-td {
            display: none;
            width: auto;
            height: auto;
        }
        td {
        }
        .mod-td input {
            height: 100%;
            width: 100%;
            border-width: 2px;
            border-style: dashed;
        }
        #formAgregar {
            display: none;
        }
        .btn-rojo {
            background-color: #ff5959ff;
            height: 35px;
            border-radius: 5px;
            padding-left: 10px;
            padding-right: 10px;
            border-color: #d04242ff;
            border-width: 1px;
            border-style: solid;
            font-weight: bold;
            min-width: 100px;
        }
        .btn-rojo:hover {
            background-color: #f3193dff;
        }
        .btn-amarillo {
            background-color: #fff263ff;
            height: 35px;
            border-radius: 5px;
            padding-left: 10px;
            padding-right: 10px;
            border-color: #facb2fff;
            border-width: 1px;
            border-style: solid;
            font-weight: bold;
            min-width: 100px;
        }
        .btn-amarillo:hover {
            background-color: #ffee00ff;
        }
        .btn-verde {
            background-color: #b1fd54ff;
            height: 35px;
            border-radius: 5px;
            padding-left: 10px;
            padding-right: 10px;
            border-color: #6da10cff;
            border-width: 1.5px;
            border-style: solid;
            font-weight: bold;
            min-width: 100px;
            margin:0px;
        }
        .btn-verde:hover {
            background-color: #96e811ff;
        }
        .btn-gris {
            background-color: #c4c4c4ff;
            height: 35px;
            border-radius: 5px;
            padding-left: 10px;
            padding-right: 10px;
            border-color: #b5b5b5ff;
            border-width: 1.5px;
            border-style: solid;
            font-weight: bold;
            min-width: 100px;
            font-style: bold;
        }
        .btn-gris:hover {
            background-color: #696767ff;
            border-color: #a9a8a8ff;

        }
        input[type="text"], input[type="number"] {
            font-size: medium;
            margin-top: 2px;
            margin-bottom: 2px;
            
        }
        .td-derecha {
            text-align: end;
        }
        #addTable {
            border-style: none;
        }
        .indicador {
            width: 35px;
        }
        #productos {
            border-collapse: collapse;
            border: none;
        }
        #productos th {
            border-width: 2px;
            border-style: solid;
            background-color: #6ca7ceff;
            color: #fff;
            border-color: #3e3e3eff;
        }
        #productos td, #productos th {
            padding-top: 2px;
            padding-bottom: 2px;
        }
        #productos tr:nth-child(even) {
            background-color: #b5e0e4ff;
        }
        .td-mid {
            border-bottom: solid;
            border-right: dashed;
            border-width: 2px;
            border-right-color: #3e3e3eff;
        }
        .td-ini {
            border-left: solid;
            border-right: solid;
            border-bottom: solid;
            text-align: center;
            border-width:2px;
            border-color: #3e3e3eff;
        }
        .td-fin {
            border-right: solid;
            border-bottom: solid;
            border-width:2px;
            border-color: #3e3e3eff;

        }
        .no-border {
            border: none;
            padding-left: 5px;
            padding-right: 5px;
            background-color: white;
        }
        img {
            width: 15px;
            vertical-align: middle;
            margin-left: 4px;
        }
        h1 {
            color: #597de7ff ;
            font-family: "Lucida Sans Unicode", "Lucida Grande", sans-serif;
            font-weight: bold;
            font-style:italic;
            background-color: #b3ed75ec;
            height: 60px;
            text-align:center;
            border-radius:9px;
            margin-bottom: 4px;
            padding-top:5px;
            padding-bottom:1px;
            justify-content:center;
        }

        
    </style>
</head>
<body>
    <form action="logout.php">
        <input type="submit" class="btn-gris" value="Cerrar sesión ➜]">
    </form>
    <button class="btn-verde" id="btnVerAdd" onclick="vistaAdd()">
        Agregar producto ➕
       <!-- <img src="img/agregar.png" alt=""> -->
    </button>
    <br><br>
    <form id="formAgregar" action="insertar.php" method="POST">
        <table id="addTable">
            <tr>
                <td><label for="nombre">Producto: </label></td>
                <td class="td-derecha"><input id="nombre" name="nombre" class="addInput" type="text" placeholder="Producto" required></td>
            </tr>
            <tr>
                <td><label for="precio">Precio: </label></td>
                <td class="td-derecha"><input id="precio" name="precio" class="addInput" type="number" step="0.01" placeholder="Precio" required min="0"></td>
            </tr>
            <tr>
                <td><label for="nombre">Descripción: </label></td>
                <td class="td-derecha"><input id="desc" name="desc" class="addInput" type="text" placeholder="Descripción"></td>
            </tr>
            <tr>
                <td></td>
                <td class="td-derecha"><input class="btn-verde" type="submit" value="Añadir ✅"></td>
            </tr>
        </table>
        <br>
    </form>
    <table id="productos" border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Precio</th>
                <th>Descripción</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($productos as $producto): ?>
                <tr>
                    <form action="modificar.php" method="POST">
                        <td class="td-ini">
                            <div><?php echo $producto[0] ?></div>
                            <input name="id" type="hidden" value="<?php echo $producto[0] ?>">
                        </td>
                        <td class="td-mid">
                            <div class="mod-norm<?php echo $producto[0] ?>"><?php echo $producto[1] ?></div>
                            <div class="mod-td mod-td<?php echo $producto[0] ?>"><input name="nombre" type="text" value="<?php echo $producto[1] ?>" required></div>
                        </td>
                        <td class="td-mid">
                            <div class="mod-norm<?php echo $producto[0] ?>"><?php echo $producto[2] ?></div>
                            <div class="mod-td mod-td<?php echo $producto[0] ?>"><input name="precio" type="number" step="0.01" value="<?php echo $producto[2] ?>" required min="0"></div>
                        </td>
                        <td class="td-fin">
                            <div class="mod-norm<?php echo $producto[0] ?>"><?php echo $producto[3] ?></div>
                            <div class="mod-td mod-td<?php echo $producto[0] ?>"><input name="desc" type="text" value="<?php echo $producto[3] ?>"></div>
                        </td>
                        <td class="no-border"><input id="btnSave<?php echo $producto[0] ?>" class="btn-amarillo mod-td" type="submit" value=" Guardar  &#128193;"></td>
                    </form>
                    <td class="no-border">
                        <button class="btn-amarillo" id="btnMod<?php echo $producto[0] ?>" onclick="vistaMod(<?php echo $producto[0] ?>)">
                            Modificar📝
                 <!--        <img src="img/editar.png" alt="Modificar"> -->
                        </button></td>
                    <form action="eliminar.php" method="POST">
                        <td class="no-border">
                            <button class="btn-rojo">
                                Eliminar
                                <img src="img/eliminar.png" alt="eliminar">
                            </button>
                            <input name="id" type="hidden" value="<?php echo $producto[0] ?>">
                        </td>
                    </form>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <script>
        function viewHide(elemento, visibilidad) {
            if(elemento.style.display == "none" || elemento.style.display == "") {
                elemento.style.display = visibilidad
                return true
            } else {
                elemento.style.display = "none"
                return false
            }
        }

        function vistaAdd() {
            let btn = document.getElementById("btnVerAdd")
            let addInputs = document.getElementsByClassName("addInput")
            if(viewHide(document.getElementById("formAgregar"), "block")) {
                btn.textContent = "Cancelar ❌ "
                btn.className = "btn-gris"
            } else {
                btn.textContent = "Agregar producto ➕"
                btn.className = "btn-verde"
                for(let i=0; i<addInputs.length; i++) {
                    addInputs[i].value = ""
                }
            }
        }

        function vistaMod(id) {
            let btn = document.getElementById("btnMod"+id)
            let btnSave = document.getElementById("btnSave"+id)
            let modInputs = document.getElementsByClassName("mod-td"+id)
            let modText = document.getElementsByClassName("mod-norm"+id)

            viewHide(btnSave, "block")
            for(let i=0; i<modInputs.length; i++){
                if(viewHide(modInputs[i], "flex")) {
                    modText[i].style.display = "none"
                } else {
                    modText[i].style.display = "block"
                }
            }
            if(modText[0].style.display == "none") {
                btn.textContent = "Cancelar ❌ "
                btn.className = "btn-gris"
            } else {
                btn.textContent = "Modificar 📝 "
                btn.className = "btn-amarillo"
                for(let i=0; i<modInputs.length; i++) {
                    modInputs[i].firstChild.value = modText[i].textContent
                }
            }
        }
    </script>
</body>
</html>