<?php
$user="root";
$pass="";
$server="localhost";
$db="recetas_db";
$con=mysqli_connect($server,$user,$pass) or die("error al conectar a la base de datos".mysql_error());
mysqli_select_db($con,$db);
?>