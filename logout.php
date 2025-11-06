<?php
    session_start();
    setcookie("user", $_SESSION["user"], time()-10);
    setcookie("password", $_SESSION["password"], time()-10);
    session_unset();

    header("Location: login.php")
?>