<?php
include('conectbd.php');
//$usuario=$_POST['usuario'];
//$contraseña=$_POST['contraseña'];
session_start();

$user=$conexion->real_escape_string($_POST['user']);
$pass=$conexion->real_escape_string($_POST['pass']);

$_SESSION['user']=$user;

$consulta="SELECT*FROM usuarios where user='$user' and pass='$pass'";
$resultado=mysqli_query($conexion,$consulta);

$filas=mysqli_num_rows($resultado);

if($filas){
  
    header("location:index.php");

}else{
    ?>
    <?php
    include("login.html");

  ?>
  <h1 class="bad">ERROR DE AUTENTIFICACION</h1>
  <?php
}
mysqli_free_result($resultado);
mysqli_close($conexion);
