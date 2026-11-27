<?php
session_start();
    $nombre = $_GET['nombre'];
    $edad = $_GET['edad'];
    // echo "<h1> $nombre.</h1>";
    // echo "<br>";
    // echo "<h2>$edad.</h2>";
    if($edad >= 18){
        header("Location: mayor.php");
        $_SESSION['nombre'] = $nombre;
    }else{
        header("Location: menor.html");
}
?>