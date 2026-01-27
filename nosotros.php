<?php
$pageTitle = "Sobre Nosotros - Micropigmentación Capilar";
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="logo">
            <a href="index.php">deBustos</a>
        </div>
        <div class="header-right">
            <!-- Botón de hamburguesa móvil-exclusivo -->
            <button class="hamburger-menu" aria-label="Toggle navigation">
                <span class="hamburger-icon"></span>
            </button>
            <nav class="main-nav">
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

    <main class="container-nosotros">
        <section class="about-us-content">
            <h1>Sobre Nosotros</h1>
            <img src="img/periodico.jpg" alt="Micropigmentación Capilar" class="about-us-image">
            <p>deBustos Micropigmentación te ofrece una solución personalizada y no invasiva a la alopecia, buscando siempre un resultado 100% natural.</p>
            <p>Con un firme compromiso hacia la calidad y satisfacción del cliente, utiliza los mejores productos y técnicas de última generación para que parezca tu propio pelo.</p>
            <p>Consulta todas tus dudas y apúntate al cambio.</p>
            <p>Comenzaremos nuestro camino profesional próximamente. Abriremos agendas. Pide tu cita gratuita.</p>
            <p>En continuo crecimiento, buscando siempre mejorar con las técnicas actuales y cumpliendo las normativas de la UE.</p>
            <p>El compromiso es siempre la total y absoluta satisfacción del cliente.</p>
            <p>Pertenecemos a la Asociación Española de Micropigmentación, centrados en la calidad, buscando siempre la continua formación para garantizar el mejor resultado posible para los clientes.</p>
            <div class="social-icons">
                <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 Tu Nombre o Empresa. Todos los derechos reservados.</p>
        </div>
    </footer>

</body>
</html>
<!-- Lógica JS del menú al final del cuerpo -->
<script>
const hamburgerButton = document.querySelector('.hamburger-menu');
const mainNav = document.querySelector('.main-nav');
hamburgerButton.addEventListener('click', () => {
    mainNav.classList.toggle('active');
    hamburgerButton.classList.toggle('active');
});
</script>