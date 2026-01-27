<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preguntas Frecuentes - Art & Care Beauty Lab</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/faq.css">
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

    <main>
        <section class="faq-section">
            <h1>Preguntas Frecuentes</h1>

            <div class="faq-item">
                <button class="accordion">¿QUÉ ES LA MICROPIGMETACIÓN CAPILAR?</button>
                <div class="panel">
                    <p>La micropigmentación es una técnica estética no invasiva que consiste en implantar pequeñas partículas de pigmento en la piel de manera semipermanente para mejorar la apariencia del cuero cabelludo, imitando el folículo capilar.</p>
                </div>
            </div>

            <div class="faq-item">
                <button class="accordion">¿CUÁNTO DURAN LOS RESULTADOS?</button>
                <div class="panel">
                    <p>El tratamiento es semi-permanente. Los resultados pueden durar entre 2 y 3 años de forma óptima, dependiendo del tipo de piel y del cuidado posterior al procedimiento. Requiere de un retoque cada 2-3 años. El pigmento es permanente, pero debido a la exposición al sol, sudoración y vida cotidiana hay que retocar para mantener el aspecto original.</p>
                </div>
            </div>

            <div class="faq-item">
                <button class="accordion">¿ES UN PROCEDIMIENTO DOLOROSO?</button>
                <div class="panel">
                    <p>El procedimiento puede causar una ligera incomodidad, pero no es doloroso. Se utiliza una técnica no invasiva, el pigmento se inserta en la capa más superficial, en la epidermis, no es un tatuaje ni requiere demasiados cuidados. Es un tratamiento muy delicado y suave que es totalmente soportable.</p>
                </div>
            </div>

            <div class="faq-item">
                <button class="accordion">¿NECESITO UNA PREPARACIÓN PREVIA?</button>
                <div class="panel">
                    <p>No especialmente. Antes de realizar el tratamiento se debe ir aseado e hidratado, nada más. Si se tiene algún problema cutáneo hay que consultarlo previamente.</p>
                </div>
            </div>

            <div class="faq-item">
                <button class="accordion">¿NOTARÁN MI TRATAMIENTO?</button>
                <div class="panel">
                    <p>El proceso de la micropigmentación capilar es muy sutil y siempre buscando el resultado natural. Te preguntarán: ¿te has hecho algo? ¡Qué bien te ves! Pensarán que es tu propio pelo.</p>
                </div>
            </div>

            <div class="faq-item">
                <button class="accordion">NO ESTOY SEGURO/A, ¿ES ADECUADO PARA MÍ?</button>
                <div class="panel">
                    <p>Cada tratamiento es personalizado. Se estudia cada caso y se busca una solución acorde con tus necesidades. No tengas miedo, resuelvo tus dudas y te aconsejo.</p>
                </div>
            </div>

            <div class="faq-item">
                <button class="accordion">QUIERO UN CAMBIO</button>
                <div class="panel">
                    <p>Perfecto. El primer paso es querer mejorar. En un primer contacto analizo tu caso y te informo de los pasos a seguir, con total transparencia y sinceridad. Mi tratamiento es totalmente personalizado y con un seguimiento para lograr el cambio que buscas.</p>
                </div>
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

    <script>
        const accordions = document.querySelectorAll('.accordion');

        accordions.forEach(acc => {
            acc.addEventListener('click', function() {
                this.classList.toggle('active');
                const panel = this.nextElementSibling;
                if (panel.style.maxHeight) {
                    panel.style.maxHeight = null;
                } else {
                    panel.style.maxHeight = panel.scrollHeight + 'px';
                }
            });
        });
    </script>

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