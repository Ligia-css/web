<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Servicios Tecnológicos</title>
	<link rel="stylesheet" type="text/css" href="style.css">
	 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
	<header>
		<center>
				<img src="logo.webp">
				<nav>
					<ul>
						<li><a href="index.php">Inicio</a></li>
						<li><a href="telefonos.php">Teléfonos</a></li>
						<li><a href="computadoras.php">Computadoras</a></li>
						<li><a href="camaras.php">Cámaras de Seguridad</a></li>
					</ul>
				</nav>
		</center>
	</header>
	<section>
		<?php 
			$codigo = $_POST['aaa'];
			$nombre = $_POST['bbb'];
			$precio = $_POST['ccc'];
			$caracteristicas = $_POST['ddd'];
			$imagen = $_FILES['eee']['tmp_name'];
			$rutatemporal = $_FILES['eee']['tmp_name'];
			$carpetadestino = "fotos/";

			$rutafinal = $carpetadestino . basename($imagen);
			if (move_uploaded_file($rutatemporal, $rutafinal)) {
				echo "<center><h3>Imágen cargada correctamente!!</h3></center>";
			}
			else{
				echo "<center><h3>Error al subir la imágen!!</h3></center>";
			}

			$servidor = "localhost";
			$usuario = "root";
			$pass = "12345678*-";	
			$basedatos="serviciostecnologicoss";
			$conexion = mysqli_connect($servidor,$usuario,$pass,$basedatos);

			if (!$conexion) {
			 	die("Error de Conexión; " . mysqli_connect_error());
			 } 
			$sql = "INSERT INTO camaras(codigo,nombre,precio,caracteristicas,imagen) VALUES('$codigo','$nombre','$precio','$caracteristicas','$rutafinal')";
			mysqli_query($conexion,$sql);

			echo "<center><h4>Producto Registrado</h4></center>";
		?>	
	</section>

</body>
</html>	