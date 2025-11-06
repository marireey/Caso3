<?php
    include "bdController.php";

    if(count($_POST)>0) {
        $query = "DELETE FROM productos WHERE id=".$_POST["id"].";";
        actualizar(["localhost:3306","root","mar18","tienda"], $query);
        header("Location: panel.php");
    } else {
        header("Location: login.php");
    }
?>