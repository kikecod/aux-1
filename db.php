<?php

$conn = new mysqli("localhost", "root", "", "concesionario1");

if($conn->connect_error){
    die("Fallo en la conexion: " .$conn->$connect_error);  
}
?>