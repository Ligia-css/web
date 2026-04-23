<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
	<link rel="stylesheet" type="text/css" href="style.css">
	<title>Registro de Teléfonos</title>
</head>
<body>
	<header>
		<center><h2>Servicios Tecnológicos<h2></center>
		<center><img src="logo.webp"></center>
		<div class="formulario">
			<table class="tabla">
			<h4>Lista de Computadoras</h4>
	</header>
  <thead>
    <tr>
      <th scope="col">Código</th>
      <th scope="col">Nombre</th>
      <th scope="col">Precio</th>
      <th scope="col">Características</th>
      <th scope="col">Imágen</th>
    </tr>
  </thead>
  <tbody> 
  	<?php
  	$servidor = "localhost";
		$usuario = "root";
		$pass = "12345678*-";
		$bd = "serviciostecnologicoss";

		mysql_connect("$servidor","$usuario","$pass");
		$resultado = mysql_db_query("$bd","SELECT * FROM computadoras");
		while ($fila = mysql_fetch_array($resultado)) {
			echo "<tr><td>".$fila['codigo']."</td>";
			echo "<td>".$fila['nombre']."</td>";
			echo "<td>".$fila['precio']."</td>";
			echo "<td>".$fila['caracteristicas']."</td>";
			echo "<td><img src = '".$fila['foto']."'width = '100'></td></tr>";
		}
		mysql_free_result($resultado);
  	?>
  </tbody>
</table>
		</div>
		<center>
			<br>
			<a href="index.php"><button type="button" class="btn btn-info">Nuevo Registro</button></a>
		</center>
</body>
</html>