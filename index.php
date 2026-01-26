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
            <!-- Botón de hamburguesa para móviles -->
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
        <section class="hero">
            <div class="hero-container d-flex flex-column align-items-center vh-100 w-100">
                <!-- Canvas para efecto de hebras de pelo (impulsado por JS) -->
                <canvas id="hair-effect-canvas" class="position-absolute w-100 h-100"></canvas>
                <div class="hero-right-text text-center w-100 h-100 position-relative">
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
    <!-- Efecto de hebras de pelo (completamente en JavaScript) -->
    <script>
        // Lógica del efecto JS (sin librerías externas)
        const initHairEffect = () => {
            const canvas = document.getElementById('hair-effect-canvas');
            const ctx = canvas.getContext('2d');
            let hairStrands = [];

            // Ajusta tamaño del canvas y hebras por pantalla
            const resizeCanvas = () => {
                canvas.width = canvas.offsetWidth;
                canvas.height = canvas.offsetHeight;
                // Ajusta número de hebras para móviles
                const isMobile = window.innerWidth < 768;
                hairStrands = [];
                const strandCount = isMobile ? 80 : 150;
                for (let i = 0; i < strandCount; i++) {
                    hairStrands.push({
                        x: Math.random() * canvas.width,
                        y: Math.random() * canvas.height,
                        length: isMobile ? Math.random() * 20 + 5 : Math.random() * 30 + 10,
                        thickness: isMobile ? Math.random() * 0.4 + 0.1 : Math.random() * 0.5 + 0.2,
                        color: '#333',
                        speed: isMobile ? Math.random() * 0.1 + 0.05 : Math.random() * 0.2 + 0.1
                    });
                }
            };
            resizeCanvas();
            window.addEventListener('resize', resizeCanvas);

            // Dibuja y anima hebras de pelo
            const animateHair = () => {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                hairStrands.forEach(strand => {
                    ctx.beginPath();
                    ctx.moveTo(strand.x, strand.y);
                    ctx.lineTo(strand.x, strand.y + strand.length);
                    ctx.strokeStyle = strand.color;
                    ctx.lineWidth = strand.thickness;
                    ctx.stroke();

                    // Movimiento suave (efecto de viento)
                    strand.x += Math.sin(strand.y * 0.01) * strand.speed;
                    if (strand.x < 0 || strand.x > canvas.width) strand.x = Math.random() * canvas.width;
                });
                requestAnimationFrame(animateHair);
            };
            animateHair();
        };

        // Inicia el efecto cuando la página carga
        document.addEventListener('DOMContentLoaded', initHairEffect);

        // Lógica del menú de hamburguesa
        const hamburgerButton = document.querySelector('.hamburger-menu');
        const mainNav = document.querySelector('.main-nav');

        hamburgerButton.addEventListener('click', () => {
            mainNav.classList.toggle('active');
            hamburgerButton.classList.toggle('active');
        });
    </script>
</body>
</html>