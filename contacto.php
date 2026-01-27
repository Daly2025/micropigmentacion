<?php echo "<!-- Contacto page is loading... -->"; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - deBustos</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/contacto.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="container-fluid">
    <header>
        <div class="logo">
            <a href="index.php">deBustos</a>
        </div>
        <div class="header-right">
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
                <div class="header-cta">
                    <a href="https://api.whatsapp.com/send?phone=34617788518&text=Hola%2C%20vengo%20de%20la%20web%2C%20quisiera" class="cta-button" target="_blank">RESERVAR CITA</a>
                </div>
            </nav>
        </div>
    </header>
    <main>
        <section class="contacto-section">
            <h1>Contacto</h1>
            <p>Puedes contactarnos a través de los siguientes medios:</p>
            <p>Email: info@debustos.com</p>
            <p>Teléfono: +34 123 456 789</p>
            <div class="social-icons">
                <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
            </div>
        </section>
    </main>
<!-- Añade la lógica JS del menú al final del cuerpo -->
<script>
const hamburgerButton = document.querySelector('.hamburger-menu');
const mainNav = document.querySelector('.main-nav');
hamburgerButton.addEventListener('click', () => {
    mainNav.classList.toggle('active');
    hamburgerButton.classList.toggle('active');
});
</script>
</body>
</html>