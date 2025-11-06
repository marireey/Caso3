<?php
    include "bdController.php";

    if(count($_POST)>0) {
        $query = "INSERT INTO productos(nombre, precio, descripcion) VALUES ('".$_POST["nombre"]."',".$_POST["precio"].",'".$_POST["desc"]."');";
        insertar(["localhost:3306","root","mar18","tienda"], $query);
        header("Location: panel.php");
    } else {
        header("Location: login.php");
    }
?>