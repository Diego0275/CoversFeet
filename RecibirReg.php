<?php
include('conectbd.php');
if(isset($_POST['enviar']))
{
  session_start();
$nombre=$_POST['nombre'];
$apellido=$_POST['apellido'];
$user=$_POST['user'];
$fechanac=$_POST['fechanac'];
$pass=$_POST['pass'];

$validar="SELECT*FROM usuarios WHERE `user`='$user' or `nombre`='$nombre'";
$resultado=mysqli_query($conexion,$validar);
$aux=mysqli_num_rows($resultado);

if($aux){
?>
<h1 >Nombre de usuario o correo en uso</h1>
<?php
}
else
{
$consulta="INSERT INTO `usuarios`(`id_u`, `nombre`, `apellido`, `user`, `fecha_n`, `pass`) VALUES (Null, '$nombre', '$apellido', '$user', '$fechanac', '$pass')";

if($conexion->query($consulta) === true){
  $_SESSION["usuario"]=$usuario;
    include("../index.php");
}
}
mysqli_close($conexion);
}
