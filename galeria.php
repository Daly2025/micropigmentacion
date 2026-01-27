<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galería</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/galeria.css">
    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <header>
        <div class="header-right">
            <button class="hamburger-btn" aria-label="Abrir menú móvil"><i class="fas fa-bars"></i></button>
            <nav class="main-nav">
                <ul>
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="nosotros.php">Nosotros</a></li>
                    <li><a href="galeria.php">Galería</a></li>
                    <li><a href="faq.php">Preguntas Frecuentes</a></li>
                    <li><a href="contacto.php">Contacto</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="gallery-content">
            <h1>Nuestra Galería</h1>
            <div class="gallery-grid">
                <img src="img/1000029591.jpg" alt="Galería de imágenes" onclick="openLightbox(0)">
                <img src="img/1000029596 (1).jpg" alt="Galería de imágenes" onclick="openLightbox(1)">
                <img src="img/1000029596 (2).jpg" alt="Galería de imágenes" onclick="openLightbox(2)">
                <img src="img/1000029596.jpg" alt="Galería de imágenes" onclick="openLightbox(3)">
                <img src="img/1000029601.jpg" alt="Galería de imágenes" onclick="openLightbox(4)">
            </div>
            <!-- Lightbox para ver imágenes en grande -->
            <div class="lightbox" id="lightbox">
                <button class="lightbox-close" onclick="closeLightbox()">&times;</button>
                <button class="lightbox-arrow lightbox-prev" onclick="navigateLightbox(-1)">←</button>
                <img class="lightbox-large-img" id="lightbox-img" src="">
                <button class="lightbox-arrow lightbox-next" onclick="navigateLightbox(1)">→</button>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2023 Micropigmentación. Todos los derechos reservados.</p>
    </footer>
    <script>
        const lightbox = document.getElementById('lightbox');
        const lightboxImg = document.getElementById('lightbox-img');
        const imageSources = [
            'img/1000029591.jpg',
            'img/1000029596 (1).jpg',
            'img/1000029596 (2).jpg',
            'img/1000029596.jpg',
            'img/1000029601.jpg'
        ];
        let currentLightboxIndex = 0;

        function openLightbox(index) {
            currentLightboxIndex = index;
            lightboxImg.src = imageSources[index];
            lightbox.style.display = 'flex';
            document.body.classList.add('lightbox-open');
        }

        function closeLightbox() {
            lightbox.style.display = 'none';
            document.body.classList.remove('lightbox-open');
        }

        function navigateLightbox(direction) {
            currentLightboxIndex = (currentLightboxIndex + direction + imageSources.length) % imageSources.length;
            lightboxImg.src = imageSources[currentLightboxIndex];
        }

        // Cerrar lightbox al hacer clic fuera de la imagen
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) closeLightbox();
        });
        // Agregar lógica de alternancia del menú móvil
        const hamburgerBtn = document.querySelector('.hamburger-btn');
        const mainNav = document.querySelector('.main-nav');
        hamburgerBtn.addEventListener('click', () => {
            mainNav.classList.toggle('active');
        });
    </script>
</body>
</html>

The existing `style.css` already handles responsive display (hides hamburger on desktop, shows on ≤768px). Save the changes, clear your browser cache, and test the mobile view of `galeria.php`.