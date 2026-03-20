<!DOCTYPE html>
<html lang="es">
<head>
  <title>NAGO ROLLS</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css?family=Montserrat" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Lato" rel="stylesheet" type="text/css">
  
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body id="myPage" data-spy="scroll" data-target=".navbar" data-offset="60">

<nav class="navbar navbar-default navbar-fixed-top">
  <div class="container">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>                        
      </button>
      <a class="navbar-brand" href="#myPage">Logo</a>
    </div>
    <div class="collapse navbar-collapse" id="myNavbar">
      <ul class="nav navbar-nav navbar-right">
        <li><a href="#about">NOSOTROS</a></li>
        <li><a href="#pricing">PRECIOS</a></li>
        <li><a href="#contact">CONTACTO</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="jumbotron text-center">
  <h1>NAGO ROLL'S</h1> 
  <p>Cinnamon rolls con un toque de amor</p> 
  <!--<form>
    <div class="input-group">
      <input type="email" class="form-control" size="50" placeholder="Correo electrónico" required>
      <div class="input-group-btn">
        <button type="button" class="btn btn-danger">Suscribirse</button>
      </div>
    </div>
  </form>-->
</div>

<div id="about" class="container-fluid">
  <div class="row">
    <div class="col-sm-8">
      <h2>Sobre Nosotros</h2>
      <h4>Emprendimiento Familiar.</h4>
      <p>Ofrecemos nuestros servicios en Roles de Canela personalizados con los toppings de su preferecia establecidos en el menu.</p>
      <br><button class="btn btn-default btn-lg">Contáctanos</button>
    </div>
    <div class="col-sm-4">
      <img src="assets/img/roles1.png" class="img-rounded" alt="Cinque Terre" width="304" height="236">
    </div>
  </div>
</div>

<div id="services" class="container-fluid text-center bg-grey">
  <h2>SERVICIOS</h2>
  <h4>Lo que ofrecemos</h4>
  <br>
  <div class="row slideanim">
    <div class="col-sm-4">
      <span class="glyphicon glyphicon-heart logo-small"></span>
      <h4>Roles de Canela Tradicionales</h4>
      <p>Finamente decorados con un glaseado de queso crema y los toppings de su preferencia a elegir.</p>
    </div>
    <div class="col-sm-4">
      <span class="glyphicon glyphicon-heart logo-small"></span>
      <h4>Roles de Elote</h4>
      <p>Roles de canela tradicionales adicionados con un delicioso sabor a elote, finamente decorados con un glaseado de queso crema y los toppings de su preferencia a elegir.</p>
    </div>
    <div class="col-sm-4">
      <span class="glyphicon glyphicon-heart logo-small"></span>
      <h4>Roles de Zanahoria</h4>
      <p>Roles de canela tradicionales adicionados con un delicioso sabor a pan de Zanahoria, finamente decorados con un glaseado de queso crema y los toppings de su preferencia a elegir.</p>
    </div>
  </div>
</div>

<div id="pricing" class="container-fluid">
  <div class="text-center">
    <h2>Precios</h2>
    <h4></h4>
  </div>
  <div class="row slideanim">
    <?php foreach ($plans as $plan): ?>
    <div class="col-sm-4 col-xs-12">
      <div class="panel panel-default text-center">
        <div class="panel-heading">
          <h1><?php echo $plan['name']; ?></h1>
        </div>
        <div class="panel-body">
          <?php foreach ($plan['features'] as $feature): ?>
            <p><?php echo $feature; ?></p>
          <?php endforeach; ?>
        </div>
        <div class="panel-footer">
          <h3>$<?php echo $plan['price']; ?></h3>
          <h4>Por Pieza</h4>
          <button class="btn btn-lg">Elegir Roll</button>
        </div>
      </div>      
    </div>     
    <?php endforeach; ?>
  </div>
</div>

<div id="contact" class="container-fluid bg-grey">
  <h2 class="text-center">CONTACTO</h2>
  <div class="row">
    <div class="col-sm-5">
      <p>Contáctanos.</p>
      <p><span class="glyphicon glyphicon-map-marker"></span> Chihuahua, MX</p>
      <p><span class="glyphicon glyphicon-phone"></span> +52 614 4683132</p>
      <p><span class="glyphicon glyphicon-envelope"></span> nallely.gonzalez1895@gmail.com</p>
    </div>
    <div class="col-sm-7 slideanim">
       <form action="https://formspree.io/f/myknvnlb" method="POST">
            <input type="hidden" name="_next" value="views/gracias.php">

            <div class="row">
                <div class="col-sm-6 form-group">
                    <label for="email">Tu correo electrónico:</label>
                    <input class="form-control" id="email" type="email" name="email" placeholder="ejemplo@correo.com" required>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-12 form-group">
                    <label for="message">Tu mensaje:</label>
                    <textarea class="form-control" id="message" name="message" placeholder="Escribe tu comentario aquí..." rows="5" required></textarea>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-12 form-group">
                    <button class="btn btn-danger pull-right" type="submit" style="background-color: #f4511e; border-color: #f4511e;">Enviar</button>
                </div>
            </div>
        </form>
    </div>
  </div>
</div>

<footer class="container-fluid text-center">
  <a href="#myPage" title="Al inicio">
    <span class="glyphicon glyphicon-chevron-up"></span>
  </a>
  <p>Desarrollado bajo estructura MVC</p>
</footer>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<script src="assets/js/scripts.js"></script>

</body>
</html>