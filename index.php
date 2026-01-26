<?php
$pageTitle = "Inicio - Micropigmentación Capilar";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="container-fluid">
    <header>
        <div class="logo">
            <a href="index.php">deBustos</a>
        </div>
        <div class="header-right">
            <nav>
                <ul>
                    <li><a href="index.php">INICIO</a></li>
                    <li><a href="nosotros.php">NOSOTROS</a></li>
                    <li><a href="galeria.php">GALERIA</a></li>
                    <li><a href="faq.php">PREGUNTAS FRECUENTES</a></li>
                    <li><a href="contacto.php">CONTACTO</a></li>
                </ul>
            </nav>
            <div class="header-cta">
                <a href="https://api.whatsapp.com/send?phone=34617788518&text=Hola%2C%20vengo%20de%20la%20web%2C%20quisiera" class="cta-button" target="_blank">RESERVAR CITA</a>
            </div>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="hero-container d-flex flex-column align-items-center vh-100 w-100">
                <div class="hero-right-text text-center w-100 h-100">
                    <img src="img/logo.jpg" alt="Logo de Bustos Micropigmentación" class="hero-logo-image img-fluid w-100 h-100 object-fit-cover">
                </div>
                <!-- Social media icons removed from here -->
            </div>
        </section>

        
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 Tu Nombre o Empresa. Todos los derechos reservados.</p>
        </div>
    </footer>

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

</body>
</html>