<?php
  //Conexion a la base de datos//
  $servidor = "localhost";
  $usuario = "root";
  $clave = "";
  $bd = "formulario";

  $coneccion = mysqli_connect ($servidor, $usuario, $clave, $bd )

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://getbootstrap.com/docs/5.2/assets/css/docs.css" rel="stylesheet">
    <title>Love is Love</title>
    <link rel="stylesheet" href="inicio_sesion.css">
    <link rel="shortcut icon" href="logo-fondo redondo.png" border- type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.4/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
  
</head>
<body class="p-3 m-0 border-0 bd-example">
    
    
    <a href="https://wa.me/573043585955?text=Buen dia, me podrian dar informacion sobre sus productos?"  target="_blank" class="float">
      <li class="fa-brands fa-whatsapp"></li>
    </a>

    <header class="header">

      <nav id="nav" class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
          <img src="img/logo_transparente.png" class="img" alt="">
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div  id="navbarNavDropdown">
            <ul class="navbar-nav">
              <nav>
            <ul>
              <li>
                <a href="index.html" class="nav-item" >
                Inicio
                <span></span><span></span><span></span><span></span>
              </a>
              </li>

              
              
              
              <li>
                <a class="nav-item" href="productos.html">
                  Productos
                <span></span><span></span><span></span><span></span>
                <!--</a>
                <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                  <li><a class="dropdown-item" href="#">Copas y champañas</a></li>
                  <li><a class="dropdown-item" href="#">Otra acción</a></li>
                  <li><a class="dropdown-item" href="#">Algo más aquí</a></li>
                  
                  
                </ul>-->
                </li>
                
                <li>
                  <a href="sobre_nosotros.html" class="nav-item" >
                  Sobre nosotros
                  <span></span><span></span><span></span><span></span>
                </a>
                </li>
                <li>
                  <a href="index.php" class="nav-item" >
                    Registrate
                  <span></span><span></span><span></span><span></span>
                </a>
                </li>
              </li>
            </ul>
          </div>
        </div>
      </nav>
  
    </header>
    <div class="fondo container-fluid" style="background-image: url('./img/fondo04.jpeg'); background-repeat: no-repeat; background-size: cover;">
    
  <br>
  <br>
  <br>
  <br>
    <form method="post">
      <h1 class="rg" >Iniciar sesion</h1>
      <input type="text" name="nombre" placeholder="Nombre">
    <input type="text" name="correo" placeholder="Correo electronico">
    <input type="password" name="telefono" placeholder="Contraseña">
             <!--<div class="remember-forgot">
                
                <a class="item" href="#">¿Has olvidado tu contraseña?</a>
            </div>-->
    
    <input type= "submit" name="enviar">
    <div class="register-link">
                <p class="item1">¿No tienes cuenta? <a href="index.php">Registrar</a></p>
    </div>
  </form>
  
  <br>
  <br>
  <br>
  <br>
  </div>
    
  
  

  <footer>
      <div class="main-content">
        <div class="left box">
          <h2>Sobre nosotros</h2>
          <div class="content">
            <p class="sobre_nosotros">Esta empresa, reconocida en trabajos manuales, se dedica a crear obras únicas con amor y dedicación, buscando siempre mejorar la experiencia y atención al cliente.</p>
            <div class="icons_social"> 
              <a href="https://www.facebook.com/profile.php?id=100064143729031&mibextid=ZbWKwL" target="_blank"><span class="bi bi-facebook mx-2"></span></a>
              <a href="https://www.instagram.com/detallitos_amor45?igsh=MW93dTU2Y2puM3B3eA==" target="_blank"><span class="bi bi-instagram mx-2"></span></a>
              <a href="https://www.tiktok.com/@love_is_love953?is_from_webapp=1&sender_device=pc" target="_blank"><span class="bi bi-tiktok mx-2"></span></a>
              
              
            </div>
          </div>
        </div>
        <div class="center box">
          <h2>Contacto</h2>
          <div class="content">
            <div class="place">
              <span class="contacto footer-link bi bi-geo-alt">  Bogotá, Colombia</span>
            </div>
            <div class="phone">
              
              <i class="contacto footer-link bi bi-telephone">  +57 3043585955</i>
            </div>
            
            <div class="email">
              
              <i class="contacto footer-link bi bi-envelope">  detallitosconamor953@gmail.com</i>
            </div>
  
            <div class="envio">
              
              <i class="contacto footer-link bi bi-house-door"> Envíos de productos por toda Colombia</i>
  
            </div>
          </div>
        </div>
    </footer> 

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
  
  
</body>
</html>


<?php

  if(isset($_POST['enviar'])){
      
      $nombre = $_POST['nombre'];
      $correo = $_POST['correo'];
      $telefono = $_POST['telefono'];
      
      $insertar = "INSERT INTO inicio Values ('$nombre','$correo','$telefono','')";
      
      $coneccion = mysqli_query($coneccion,$insertar);
  }
?>