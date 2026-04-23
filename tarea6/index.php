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
		<div class="formulario">
			<h3>Registro de Teléfonos</h3>
			<form action="rtelefonos" method="POST" enctype="multipart/form-data">
			<label for="inputPassword5" class="form-label">Código</label>
			<input type="text" id="inputPassword5" class="form-control" aria-describedby="passwordHelpBlock" name="a">
			<label for="inputPassword5" class="form-label">Nombre del Producto</label>
			<input type="text" id="inputPassword5" class="form-control" aria-describedby="passwordHelpBlock" name="b">
			<label for="inputPassword5" class="form-label">Precio</label>
			<input type="text" id="inputPassword5" class="form-control" aria-describedby="passwordHelpBlock" name="c">
			<label for="inputPassword5" class="form-label">Características</label>
			<input type="text" id="inputPassword5" class="form-control" aria-describedby="passwordHelpBlock" name="d">
			<div class="mb-3">
  			<label for="formFile" class="form-label">Cargar Imágen</label>
  			<input class="form-control" type="file" id="formFile" name="e">
			</div>	
			<br>
			<button type="submit" class="btn btn-primary">Registrar Teléfonos</button>
			</form>
		</div>
		<br>
		<div class="formulario">
			<h3>Registro de Computadoras</h3>
			<form action="rcomputadoras.php" method="POST" enctype="multipart/form-data">
			<label for="inputPassword5" class="form-label">Código</label>
			<input type="text" id="inputPassword5" class="form-control" aria-describedby="passwordHelpBlock" name="aa">
			<label for="inputPassword5" class="form-label">Nombre del Producto</label>
			<input type="text" id="inputPassword5" class="form-control" aria-describedby="passwordHelpBlock" name="bb">
			<label for="inputPassword5" class="form-label">Precio</label>
			<input type="text" id="inputPassword5" class="form-control" aria-describedby="passwordHelpBlock" name="cc">
			<label for="inputPassword5" class="form-label">Características</label>
			<input type="text" id="inputPassword5" class="form-control" aria-describedby="passwordHelpBlock" name="dd">
			<div class="mb-3">
  			<label for="formFile" class="form-label">Cargar Imágen</label>
  			<input class="form-control" type="file" id="formFile" name="ee">
			</div>	
			<br>
			<button type="submit" class="btn btn-primary">Registrar Computadora</button>
			</form>
		</div>
		<br>
		<div class="formulario">
			<h3>Registro de Cámaras de Seguridad</h3>
			<form action="rcamaras" method="POST" enctype="multipart/form-data">
			<label for="inputPassword5" class="form-label">Código</label>
			<input type="text" id="inputPassword5" class="form-control" aria-describedby="passwordHelpBlock" name="aaa">
			<label for="inputPassword5" class="form-label">Nombre del Producto</label>
			<input type="text" id="inputPassword5" class="form-control" aria-describedby="passwordHelpBlock" name="bbb">
			<label for="inputPassword5" class="form-label">Precio</label>
			<input type="text" id="inputPassword5" class="form-control" aria-describedby="passwordHelpBlock" name="ccc">
			<label for="inputPassword5" class="form-label">Características</label>
			<input type="text" id="inputPassword5" class="form-control" aria-describedby="passwordHelpBlock" name="ddd">
			<div class="mb-3">
  			<label for="formFile" class="form-label">Cargar Imágen</label>
  			<input class="form-control" type="file" id="formFile" name="eee">
			</div>	
			<br>
			<button type="submit" class="btn btn-primary">Registrar Cámara</button>
			</form>
		</div>
	</section>
</body>
</html>