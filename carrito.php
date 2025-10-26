<!DOCTYPE html>
<html>
<head>
	<title>Carrito</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1.0">
	<script type="text/javascript" src="js/jquery-3.4.1.min.js"></script>
	<link rel="stylesheet" type="text/css" href="font-awesome-4.7.0/css/font-awesome.min.css">
	<link rel="shortcut icon" type="image/x-icon" href="/assets/img/iconoo.png">
</head>
<body>
	<?php include("Templates/header2.php"); 
	if(!isset($_SESSION['usuario'])){
		header("location: index.php");
	 }?>
	<div class="main-content" style="margin-top: 6em">
		<div class="content-page">
			<h3 class="h3carrito">Carrito de compras</h3>
			<div class="body-pedidos" id="space-list">
			</div>
			<?php 
				$totalGeneral = 0;
				include_once("servicios/_conexion.php");
				$query = mysqli_query($con, "SELECT * FROM usuarios WHERE email = '".$_SESSION['usuario']."'");
				while($row = mysqli_fetch_array($query)){
					$codusu = $row['id'];
				}
				$result=mysqli_query($con, "SELECT * FROM pedido ped INNER JOIN productosnkrs pro ON ped.codpro = pro.codpro WHERE ped.estado=1 AND ped.codusu = '".$codusu."'"); 
				while($fila = mysqli_fetch_array($result)){
					$precio = $fila['prepro'];
					$cantidad = $fila['cantpro'];
					$totalProducto = $precio * $cantidad;
					$totalGeneral += $totalProducto;
				}
			?>
			<h4 class="h3carrito">Total a Pagar: $<?php echo $totalGeneral;?>.00 US</h3>
			<br><h3 class="h3carrito">Procesar compra:</h3>
			<script src="https://www.paypal.com/sdk/js?client-id=test&currency=USD"></script>

			<?php echo '
			<div class="paypal" id="paypal-button-container"></div>
			<script>
			paypal.Buttons({
				style: {
					size: "small",
					shape: "pill",
					color: "blue"
				},
				createOrder: (data, actions) => {
				return actions.order.create({
					purchase_units: [{
					amount: {
						value: '.$totalGeneral.' 
					}
					}]
				});
				},
				onApprove: (data, actions) => {
				return actions.order.capture().then(function(orderData) {
					console.log("Capture result", orderData, JSON.stringify(orderData, null, 2));
					const transaction = orderData.purchase_units[0].payments.captures[0];
					alert(`Transaction ${transaction.status}: ${transaction.id}\n\nSee console for all available details`);
				});
				}
			}).render("#paypal-button-container");
			</script> ';?>
			
		</div>
	</div>
	<?php include("Templates/footer.php"); ?>
	<script type="text/javascript" src="js/main-scripts.js"></script>
	<script type="text/javascript">
		$(document).ready(function(){
			$.ajax({
				url:'servicios/pedido/get_porprocesar.php',
				type:'POST',
				data:{},
				success:function(data){
					console.log(data);
					let html='';
					for (var i = 0; i < data.datos.length; i++) {
						html+=
						'<div class="item-pedido">'+
							'<div class="pedido-img">'+
								'<img src="assets/products/'+data.datos[i].rutimapro+'">'+
							'</div>'+
							'<div class="pedido-detalle">'+
								'<h3>'+data.datos[i].nompro+'</h3>'+
								'<p><b>Descripción:</b> '+data.datos[i].despro+'</p>'+
								'<p><b>Talla:</b> '+data.datos[i].talla+'</p>'+
								'<p><b>Precio:</b> $'+data.datos[i].prepro+' US</p>'+
								'<p><b>Estado:</b> '+data.datos[i].estado+'</p>'+
								'<button onclick="delete_product('+data.datos[i].codped+')">Eliminar</button>'+
							'</div>'+
						'</div>';
					}
					if (data.datos.length==0) {
						alert("No hay productos en carrito");
					}
					document.getElementById("space-list").innerHTML=html;
				},
				error:function(err){
					console.error(err);
				}
			});
		});
		function delete_product(codped){
			$.ajax({
				url:'servicios/pedido/delete_pedido.php',
				type:'POST',
				data:{
					codped:codped,
				},
				success:function(data){
					console.log(data);
					if (data.state) {
						window.location.reload();
					}else{
						alert(data.detail);
					}
				},
				error:function(err){
					console.error(err);
				}
			});
		}
		
		
	</script>
	<script src="https://checkout.culqi.com/js/v3"></script>
	<script src="assets/js/main.js"></script>
</body>
</html>