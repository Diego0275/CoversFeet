<?php
//Linea para leer el buffer de transmisión
session_start();
$mensaje = "";

//Validar que se realiza el post
if(isset($_POST['btnAccion'])){
	//Validar que boton se acciono
	switch($_POST['btnAccion']){
		case 'Agregar':
			//Guardamos los valores en variables
			$ID = $_POST['id'];
			$NOMBRE = $_POST['nombre'];
			$DESCRIPCION = $_POST['descripcion'];
			$TALLA = $_POST['rbtnTalla'];
			$PRECIO = $_POST['precio'];
			//Validamos que  si no exista una sesion de ...
			if(!isset($_SESSION['CARRITO'])){
				//Agregamos los datos a un arreglo
				$producto = array(
				'ID' => $ID,
				'NOMBRE' => $NOMBRE,
				'DESCRIPCION' => $DESCRIPCION,
				'TALLA' => $TALLA,
				'PRECIO' => $PRECIO
				);
				//Como va a ser los primeros datos en existencia, gusrdan el arreglo en la posición cero de un arreglo 
				$_SESSION['CARRITO'][0]= $producto;
			}else{
				//Cuando exista una sesión, significa que ya se han agregado articulos al arreglo
				$numProductos = count($_SESSION['CARRITO']);
				//Agregamos los datos a un arreglo
				$producto = array(
				'ID' => $ID,
				'NOMBRE' => $NOMBRE,
				'DESCRIPCION' => $DESCRIPCION,
				'TALLA' => $TALLA,
				'PRECIO' => $PRECIO
				);
				//En el arreglo de sesion se guardan los siguientes datos del arreglo.
				$_SESSION['CARRITO'][$numProductos]= $producto;
			}
		break;
	}
}
?>