<!doctype html>
<html lang="es" data-bs-theme="light">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Preguntas Frecuentes | Bootcamp Programación y Desarrollo Web Full Stack</title>

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />

        <!-- Bootstrap Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

        <!-- Google Fonts: Poppins -->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

        <style>
            :root {
                --color-accent: rgb(16, 213, 213);
                --color-link-purple: rgb(99, 7, 161);
            }

            html,
            body {
                min-height: 100vh;
                margin: 0;
            }

            /* Barra de navegación coherente con indexlanding.php */
            .landing-nav {
                font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
            }

            .landing-nav .nav-link,
            .landing-nav .btn-usuario {
                color: #ffffff;
            }

            .landing-nav .nav-link i,
            .landing-nav .btn-usuario i {
                color: var(--color-accent);
            }

            .landing-nav .btn-usuario {
                border: 1px solid var(--color-accent);
                border-radius: 20px;
                background-color: rgba(16, 213, 213, 0.12);
            }

            .landing-nav .btn-usuario:hover,
            .landing-nav .btn-usuario:focus {
                color: #ffffff;
                background-color: rgba(16, 213, 213, 0.24);
            }

            /* Fondo a pantalla completa igual que en indexlanding.php */
            .faqs-hero-bg {
                min-height: calc(100vh - 56px);
                background-image: url("img/fondoazul.jpg");
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
                background-attachment: fixed;
                background-color: #0b2a6f;
            }

            /* Tipografía Poppins para la sección de FAQs */
            .seccion-faqs,
            .seccion-faqs h1,
            .seccion-faqs .faqs-kicker {
                font-family: 'Poppins', sans-serif;
            }

            .faqs-kicker {
                color: #ffffff;
                font-size: 1.3rem;
                letter-spacing: 2px;
                font-weight: 600;
            }

            .faqs-titulo {
                color: #ffffff;
                font-weight: 700;
            }

            .faqs-titulo span {
                color: var(--color-accent);
            }

            /* Estilos del acordeón */
            .accordion-item {
                border-radius: 8px !important;
                overflow: hidden;
            }

            .accordion-button {
                color: #212529 !important;
                background-color: #f8f9fa;
                box-shadow: none !important;
            }

            /* Color turquesa y barra lateral cuando el acordeón está abierto */
            .accordion-button:not(.collapsed) {
                color: var(--color-accent) !important;
                background-color: #f8f9fa !important;
                position: relative;
            }

            .accordion-button:not(.collapsed)::before {
                content: "";
                position: absolute;
                left: 0;
                top: 0;
                bottom: 0;
                width: 5px;
                background-color: var(--color-accent);
            }

            .faqs-link {
                color: var(--color-link-purple);
                text-decoration: underline;
            }
        </style>
    </head>

    <body class="d-flex flex-column min-vh-100">

        <header>
            <nav class="navbar navbar-expand navbar-dark bg-primary px-3 landing-nav">
                <div class="navbar-nav gap-2 gap-sm-3 flex-wrap align-items-center">

                    <a class="btn btn-sm btn-usuario d-flex align-items-center gap-2 px-3 py-2" href="#" role="button">
                        <i class="bi bi-person-fill" aria-hidden="true"></i>
                        <span>Usuario</span>
                    </a>

                    <!-- Home -->
                    <a class="nav-link d-flex align-items-center gap-2" href="indexlanding.php">
                        <i class="bi bi-house-door" aria-hidden="true"></i>
                        <span>Home</span>
                    </a>

                    <!-- Descripción -->
                    <a class="nav-link d-flex align-items-center gap-2" href="descripcion.php">
                        <i class="bi bi-file-text" aria-hidden="true"></i>
                        <span>Descripción</span>
                    </a>

                    <!-- Preguntas frecuentes -->
                    <a class="nav-link active d-flex align-items-center gap-2" href="preguntas.php" aria-current="page">
                        <i class="bi bi-question-circle" aria-hidden="true"></i>
                        <span>Preguntas frecuentes</span>
                    </a>

                </div>
            </nav>
        </header>

        <main class="flex-grow-1 faqs-hero-bg">
            <!-- ========== Start BLOQUE FAQS ========== -->
            <div class="container py-5 text-center seccion-faqs">

                <span class="d-block text-uppercase mb-1 faqs-kicker">
                    FAQs
                </span>

                <h1 class="display-5 mb-4 faqs-titulo">
                    Resolvemos <span>tus dudas</span>
                </h1>

                <div class="accordion accordion-flush" id="accordionFaqs">

                    <!-- ========== ACORDEÓN 1/9 ========== -->
                    <div class="accordion-item mb-3 border-0 shadow-sm">
                        <h2 class="accordion-header" id="heading01">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse01" aria-expanded="false" aria-controls="collapse01">
                                ¿Necesito experiencia previa para hacer el Bootcamp de programación Full Stack?
                            </button>
                        </h2>
                        <div id="collapse01" class="accordion-collapse collapse" aria-labelledby="heading01" data-bs-parent="#accordionFaqs">
                            <div class="accordion-body bg-white text-dark py-4 text-start px-4">
                                <p class="mb-3">No hace falta que tengas conocimientos previos en programación, aunque todo lo que sepas te ayudará a sacarle mayor partido al bootcamp.</p>
                                <p class="mb-3">Sí es necesario que tengas conocimientos avanzados de ofimática.</p>
                                <p class="mb-0">Para más información, consulta con nuestros asesores académicos.</p>
                            </div>
                        </div>
                    </div>

                    <!-- ========== ACORDEÓN 2/9 ========== -->
                    <div class="accordion-item mb-3 border-0 shadow-sm">
                        <h2 class="accordion-header" id="heading02">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse02" aria-expanded="false" aria-controls="collapse02">
                                ¿Necesito experiencia previa para hacer el Bootcamp de Data Science?
                            </button>
                        </h2>
                        <div id="collapse02" class="accordion-collapse collapse" aria-labelledby="heading02" data-bs-parent="#accordionFaqs">
                            <div class="accordion-body bg-white text-dark py-4 text-start px-4">
                                <p>Sí es necesario que tengas conocimientos avanzados de ofimática.</p>
                                <p>Además, recomendamos conocimientos básicos en matemáticas y estadística:</p>
                                <ul class="mb-0">
                                    <li class="mb-3"><strong>Álgebra lineal.</strong> Matrices y operaciones con matrices, vectores, dimensiones en el espacio (qué es un vector, una dimensión, n dimensiones, un plano en el espacio…). También te recomendamos repasar la resolución de ecuaciones de primer y segundo grado.</li>
                                    <li class="mb-3"><strong>Cálculo diferencial.</strong> Qué es el cálculo diferencial, para qué sirve y cómo se aplica, derivadas básicas.</li>
                                    <li class="mb-0"><strong>Probabilidad y estadística.</strong> Estadística descriptiva (media, mediana, moda, desvío estándar, test de hipótesis…). Para más información, consulta con nuestros asesores académicos.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- ========== ACORDEÓN 3/9 ========== -->
                    <div class="accordion-item mb-3 border-0 shadow-sm">
                        <h2 class="accordion-header" id="heading03">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse03" aria-expanded="false" aria-controls="collapse03">
                                ¿Necesito experiencia previa para hacer el Bootcamp de Tech Sales?
                            </button>
                        </h2>
                        <div id="collapse03" class="accordion-collapse collapse" aria-labelledby="heading03" data-bs-parent="#accordionFaqs">
                            <div class="accordion-body bg-white text-dark py-4 text-start px-4">
                                <p class="mb-3">No hace falta que tengas conocimientos previos para realizar este Bootcamp en Tech Sales, aunque todo lo que sepas te ayudará a sacarle mayor partido al bootcamp.</p>
                                <p class="mb-3">Sí es necesario que tengas conocimientos avanzados de ofimática.</p>
                                <p class="mb-3">Conviene, aunque no es para nada necesario, que tengas algo de experiencia previa en ventas o relaciones con clientes.</p>
                                <p class="mb-0">Para más información, consulta con nuestros asesores académicos.</p>
                            </div>
                        </div>
                    </div>

                    <!-- ========== ACORDEÓN 4/9 ========== -->
                    <div class="accordion-item mb-3 border-0 shadow-sm">
                        <h2 class="accordion-header" id="heading04">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse04" aria-expanded="false" aria-controls="collapse04">
                                ¿Es necesario un portátil para realizar el Bootcamp?
                            </button>
                        </h2>
                        <div id="collapse04" class="accordion-collapse collapse" aria-labelledby="heading04" data-bs-parent="#accordionFaqs">
                            <div class="accordion-body bg-white text-dark py-4 text-start px-4">
                                <p class="mb-3">Sí, para todos nuestros bootcamps presenciales necesitamos que traigas un equipo portátil. Así trabajarás con tu propio equipo desde un principio, podrás tener todos tus proyectos en un solo lugar y podrás hacer trabajo desde tu casa.</p>
                                <p class="mb-0">Te recomendamos un ordenador con menos de 4 años de antigüedad que pueda soportar los diferentes programas de programación.</p>
                            </div>
                        </div>
                    </div>

                    <!-- ========== ACORDEÓN 5/9 ========== -->
                    <div class="accordion-item mb-3 border-0 shadow-sm">
                        <h2 class="accordion-header" id="heading05">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse05" aria-expanded="false" aria-controls="collapse05">
                                ¿Por qué ID Bootcamps?
                            </button>
                        </h2>
                        <div id="collapse05" class="accordion-collapse collapse" aria-labelledby="heading05" data-bs-parent="#accordionFaqs">
                            <div class="accordion-body bg-white text-dark py-4 text-start px-4">
                                <ul class="mb-0">
                                    <li class="mb-3">
                                        Mira lo que dicen nuestros bootcampers que ya han pasado por las aulas en sus
                                        <a href="https://goo.gl/maps/3r6nKEZcpM7o79xu6" target="_blank" rel="noopener noreferrer" class="fw-semibold faqs-link">reseñas de Google</a>.
                                    </li>
                                    <li class="mb-3">Tenemos más de 10 años de experiencia en formación a través de ID Digital School, ofreciendo másteres oficiales en colaboración con la Universidad Camilo José Cela.</li>
                                    <li class="mb-3">Contamos con el apoyo de Selecta Digital, consultora de recursos humanos especializada en perfiles IT.</li>
                                    <li class="mb-0">Nuestros profesores son profesionales en activo, en contacto directo con el mercado laboral al que vas a salir una vez finalizado tu bootcamp.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- ========== ACORDEÓN 6/9 ========== -->
                    <div class="accordion-item mb-3 border-0 shadow-sm">
                        <h2 class="accordion-header" id="heading06">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse06" aria-expanded="false" aria-controls="collapse06">
                                ¿Contáis con becas para los alumnos?
                            </button>
                        </h2>
                        <div id="collapse06" class="accordion-collapse collapse" aria-labelledby="heading06" data-bs-parent="#accordionFaqs">
                            <div class="accordion-body bg-white text-dark py-4 text-start px-4">
                                <p class="mb-0">Claro, tenemos varios programas de becas para ayudarte con tu formación. Consulta con nuestros asesores académicos, ellos te explicarán mejor nuestras becas y a cuál puedes aplicar.</p>
                            </div>
                        </div>
                    </div>

                    <!-- ========== ACORDEÓN 7/9 ========== -->
                    <div class="accordion-item mb-3 border-0 shadow-sm">
                        <h2 class="accordion-header" id="heading07">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse07" aria-expanded="false" aria-controls="collapse07">
                                ¿Tenéis opciones de financiación?
                            </button>
                        </h2>
                        <div id="collapse07" class="accordion-collapse collapse" aria-labelledby="heading07" data-bs-parent="#accordionFaqs">
                            <div class="accordion-body bg-white text-dark py-4 text-start px-4">
                                <p class="mb-0">Sí, contamos con diferentes opciones de pagos y de financiación. Consulta con nuestros asesores académicos para ver cuál es la opción que mejor se adapta a ti.</p>
                            </div>
                        </div>
                    </div>

                    <!-- ========== ACORDEÓN 8/9 ========== -->
                    <div class="accordion-item mb-3 border-0 shadow-sm">
                        <h2 class="accordion-header" id="heading08">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse08" aria-expanded="false" aria-controls="collapse08">
                                ¿Qué pasa una vez finaliza el Bootcamp?
                            </button>
                        </h2>
                        <div id="collapse08" class="accordion-collapse collapse" aria-labelledby="heading08" data-bs-parent="#accordionFaqs">
                            <div class="accordion-body bg-white text-dark py-4 text-start px-4">
                                <p class="mb-3">Nuestro compromiso contigo va más allá de tu formación. Queremos acompañarte en tu proceso de búsqueda de empleo, por eso, de la mano de Selecta Digital (consultora de recursos humanos especializada en perfiles IT) hemos diseñado un programa de carreras profesionales para ayudarte tanto durante como al finalizar el bootcamp.</p>
                                <p class="mb-3">Una vez termine tu formación, saldrás con un perfil Junior y podrás incorporarte al mercado laboral.</p>
                                <p class="mb-0">
                                    En
                                    <a href="https://iddigitalschool.com/bootcamps/empleo/" target="_blank" rel="noopener noreferrer" class="fw-semibold faqs-link">esta página</a>
                                    puedes ver toda la información de nuestro servicio.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- ========== ACORDEÓN 9/9 ========== -->
                    <div class="accordion-item mb-3 border-0 shadow-sm">
                        <h2 class="accordion-header" id="heading09">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse09" aria-expanded="false" aria-controls="collapse09">
                                ¿Qué diferencia hay entre Bootcamp y un Máster?
                            </button>
                        </h2>
                        <div id="collapse09" class="accordion-collapse collapse" aria-labelledby="heading09" data-bs-parent="#accordionFaqs">
                            <div class="accordion-body bg-white text-dark py-4 text-start px-4">
                                <p class="mb-3">Los bootcamps son formaciones muy prácticas y muy intensas. Su objetivo es que en 450 horas salgas con un perfil junior. Un máster suele tener una duración más extensa (de uno a dos años) y tener un carácter más teórico. Un bootcamp es, por tanto, mucho más condensado que un máster.</p>
                                <p class="mb-0">En nuestro caso elegimos los bootcamps tecnológicos para nuestra formación: en cuestión de poco tiempo puedes alcanzar un nivel muy alto de conocimiento en una materia.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <!-- ========== End BLOQUE FAQS ========== -->
        </main>

        <footer>
            <!-- place footer here -->
        </footer>

        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>