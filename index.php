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
</head>
<body class="container-fluid">
    <header>
        <div class="logo">
            <a href="index.php">deBustos</a>
        </div>
        <div class="header-right">
            <nav>
                <ul>
                    <li><a href="#nosotros">NOSOTROS</a></li>
                    <li><a href="#galeria">GALERIA</a></li>
                    <li><a href="faq.php">PREGUNTAS FRECUENTES</a></li>
                    <li><a href="#contacto">CONTACTO</a></li>
                </ul>
            </nav>
            <div class="header-cta">
                <a href="https://api.whatsapp.com/send?phone=34617788518&text=Hola%2C%20vengo%20de%20la%20web%2C%20quisiera" class="cta-button" target="_blank">RESERVAR CITA</a>
            </div>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="hero-container">
                <div class="hero-left">
                    <div class="social-icons">
                        <a href="#"><img src="images/facebook.png" alt="Facebook"></a>
                        <a href="#"><img src="images/instagram.png" alt="Instagram"></a>
                        <a href="#"><img src="images/twitter.png" alt="Twitter"></a>
                        <a href="#"><img src="images/tiktok.png" alt="TikTok"></a>
                    </div>
                    <a href="https://api.whatsapp.com/send?phone=34617788518&text=Hola%2C%20vengo%20de%20la%20web%2C%20quisiera" class="cta-button-hero" target="_blank">RESERVAR CITA</a>
                </div>
                <div class="hero-right-text">
                    <h1>APUNTATE AL CAMBIO</h1>
                </div>
            </div>
        </section>

        <section id="nosotros" class="container-nosotros">
            <div class="about-us-content">
                <h1>Sobre Nosotros</h1>
                <img src="img/micro.jpg" alt="Micropigmentación Capilar" class="about-us-image">
                <p>deBustos Micropigmentación te ofrece una solución personalizada y no invasiva a la alopecia, buscando siempre un resultado 100% natural.</p>
                <p>Con un firme compromiso hacia la calidad y satisfacción del cliente, utiliza los mejores productos y técnicas de última generación para que parezca tu propio pelo.</p>
                <p>Consulta todas tus dudas y apúntate al cambio.</p>
                <p>Comenzaremos nuestro camino profesional próximamente. Abriremos agendas. Pide tu cita gratuita.</p>
                <p>En continuo crecimiento, buscando siempre mejorar con las técnicas actuales y cumpliendo las normativas de la UE.</p>
                <p>El compromiso es siempre la total y absoluta satisfacción del cliente.</p>
                <p>Pertenecemos a la Asociación Española de Micropigmentación, centrados en la calidad, buscando siempre la continua formación para garantizar el mejor resultado posible para los clientes.</p>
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