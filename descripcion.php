<!doctype html>
<html lang="es" data-bs-theme="light">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Descripción | Bootcamp Programación y Desarrollo Web Full Stack</title>

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />

        <!-- Bootstrap Icons -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

        <style>
            :root {
                --color-accent: rgb(16, 213, 213);
                --card-fulltime-bg: rgb(2, 13, 34);
                --card-fulltime-border: #2a3447;
                --card-parttime-bg: rgb(17, 42, 84);
                --card-parttime-border: rgba(16, 213, 213, 0.45);
            }

            html,
            body {
                min-height: 100vh;
                margin: 0;
            }

            /* Barra de navegación */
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

            /* Fondo principal a pantalla completa */
            .descripcion-hero-bg {
                min-height: calc(100vh - 56px);
                background-image: url("img/fondoazul.jpg");
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
                background-color: #0b2a6f;
            }

            .text-accent-cyan {
                color: var(--color-accent);
            }

            .descripcion-icono {
                height: 84px;
                width: auto;
            }

            /* Igualar altura de cabeceras izquierda y derecha en escritorio */
            @media (min-width: 992px) {
                .seccion-header-bloque {
                    min-height: 88px;
                    display: flex;
                    align-items: center;
                }
            }

            /* Tarjeta glassmorphism izquierda */
            .descripcion-glass-card {
                background-color: rgba(255, 255, 255, 0.18);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.4) !important;
                border-radius: 12px;
                color: #ffffff;
            }

            .descripcion-glass-card a {
                color: var(--color-accent);
                font-weight: 600;
                text-decoration: underline;
            }

            /* Tarjetas de modalidades derecha: proporción compacta y alargada */
            .card-modalidad-fulltime {
                background-color: var(--card-fulltime-bg);
                border: 1px solid var(--card-fulltime-border);
                border-radius: 12px;
            }

            .card-modalidad-parttime {
                background-color: var(--card-parttime-bg);
                border: 1px solid var(--card-parttime-border);
                border-radius: 12px;
            }

            .modalidad-subtexto {
                opacity: 0.9;
            }

            .modalidad-etiqueta {
                color: #9ca3af;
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

                    <!-- Preguntas frecuentes -->
                    <a class="nav-link d-flex align-items-center gap-2" href="preguntas.php">
                        <i class="bi bi-question-circle" aria-hidden="true"></i>
                        <span>Preguntas frecuentes</span>
                    </a>

                </div>
            </nav>
        </header>

        <main class="flex-grow-1 d-flex">
            <!-- ========== Start BLOQUE 1 ========== -->
            <section class="container-fluid descripcion-hero-bg py-5 px-3">
                <div class="row justify-content-center align-items-start g-4">

                    <!-- ========== COLUMNA IZQUIERDA (Texto explicativo) ========== -->
                    <div class="col-12 col-lg-6">
                        <!-- Contenedor flexible para alinear icono y textos -->
                        <div class="d-flex align-items-center mb-4 seccion-header-bloque">
                            <img src="img/iconoordenador.png" alt="Icono ordenador" class="me-3 descripcion-icono">
                            <div>
                                <h5 class="fw-bold mb-1 text-accent-cyan text-uppercase">DESCRIPCIÓN</h5>
                                <h1 class="h2 fw-bold text-white m-0">Conoce el bootcamp</h1>
                            </div>
                        </div>

                        <div class="card descripcion-glass-card shadow">
                            <div class="card-body p-4">
                                <p class="text-white mb-3">
                                    El desarrollador <a href="https://iddigitalschool.com/bootcamps/que-es-full-stack/" target="_blank" rel="noopener noreferrer">Full Stack</a> es aquel que puede moverse tanto en la parte del Front-End como en el Back-End. Además, estos programadores deben manejar diferentes sistemas operativos y lenguajes de programación. Se trata de un perfil todoterreno imprescindible en cualquier proyecto de desarrollo de aplicaciones web.
                                </p>

                                <p class="text-white mb-3">
                                    Basándose en el lenguaje JavaScript, en el Bootcamp de programación y desarrollo web Full Stack aprenderás a desenvolverte en cualquiera de las etapas que conlleva el desarrollo de una aplicación web gracias a uno de los stack más potentes actualmente, el stack MEAN, compuesto por las siguientes tecnologías: MongoDB, Express, Angular y NodeJS.
                                </p>

                                <p class="text-white mb-3">
                                    De entre los lenguajes orientados al desarrollo web, JavaScript es uno de los que más ha evolucionado, asentándose y creando una gran comunidad. Esto hace que sea el lenguaje de programación base escogido para nuestro bootcamp de desarrollo web.
                                </p>

                                <p class="text-white mb-3">
                                    Cada día se hace más imprescindible el manejo de las diferentes herramientas de Inteligencia Artificial para incluirlas en nuestro trabajo como desarrolladores de software. Obtener unas buenas bases y asentar los conceptos nos proporciona el conocimiento necesario para, a partir de esos buenos cimientos, podamos construir grandes aplicaciones. La ayuda de todas estas herramientas de IA nos agiliza el trabajo y nos permite alcanzar objetivos mucho más altos en menos tiempo.
                                </p>

                                <p class="text-white mb-3">
                                    Durante las primeras semanas asentamos las necesidades básicas y los conceptos necesarios para poder crecer como desarrolladores. Una vez tenemos todo bien asentado, podemos empezar a volar de la mano de ciertas herramientas de Inteligencia artificial, como es GitHub Copilot.
                                </p>

                                <p class="text-white mb-3">
                                    Existen muchos modelos de IA trabajando para mejorar la experiencia del desarrollador, pero, GitHub Copilot aúna todo lo necesario para convertirse en la herramienta fundamental. Aprendiendo de todo el contenido de GitHub (la plataforma por excelencia para guardar y compartir código) es capaz de saber en qué contexto está trabajando y agilizar nuestro desarrollo en función del código ya desarrollado. Además incluye herramientas para poder hacer preguntas o generación de documentación muy centrada en nuestro contenido.
                                </p>

                                <p class="text-white mb-0">
                                    Conviértete en programador junior Full Stack con nosotros, aprende las tecnologías más punteras con el mejor equipo y el mejor apoyo.
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- ========== FIN COLUMNA IZQUIERDA ========== -->

                    <!-- ========== COLUMNA DERECHA (Modalidades) ========== -->
                    <div class="col-12 col-lg-5">
                        <!-- Encabezado de Modalidades -->
                        <div class="mb-4 seccion-header-bloque">
                            <div>
                                <h5 class="fw-bold mb-1 text-accent-cyan text-uppercase">MODALIDADES</h5>
                                <h2 class="h2 fw-bold text-white m-0">Nos ajustamos a tu tiempo</h2>
                            </div>
                        </div>

                        <!-- 1. TARJETA FULL-TIME | INTENSIVO -->
                        <div class="card p-4 text-white w-100 mb-4 shadow card-modalidad-fulltime">
                            <div class="row align-items-center mb-3">
                                <div class="col-8">
                                    <h3 class="h4 fw-bold mb-0 text-accent-cyan">Full-Time | Intensivo</h3>
                                </div>
                                <div class="col-4 text-end">
                                    <span class="fs-2 fw-bold text-accent-cyan">6250€</span>
                                </div>
                            </div>

                            <p class="text-light mb-4 modalidad-subtexto">
                                ¿Prefieres completar tu formación en solo 3 meses?<br>
                                Descubre la modalidad Full-Time, disponible en remoto o presencial.
                            </p>

                            <div class="row text-start g-2">
                                <!-- Columna 1: Duración -->
                                <div class="col-4 col-sm-3">
                                    <span class="d-block small mb-1 modalidad-etiqueta">Duración</span>
                                    <span class="d-block">450 horas</span>
                                    <span class="d-block">3 meses</span>
                                </div>

                                <!-- Columna 2: Horario -->
                                <div class="col-8 col-sm-6">
                                    <span class="d-block small mb-1 modalidad-etiqueta">Horario</span>
                                    <span class="d-block">Lunes – Jueves de 9:00 a 18:00</span>
                                    <span class="d-block">Viernes de 9:00 a 14:00</span>
                                </div>

                                <!-- Columna 3: Próxima convocatoria -->
                                <div class="col-12 col-sm-3 mt-3 mt-sm-0">
                                    <span class="d-block small mb-1 modalidad-etiqueta">Próxima convocatoria</span>
                                    <span class="d-block">-</span>
                                </div>
                            </div>
                        </div>

                        <!-- 2. TARJETA PART-TIME | TIEMPO PARCIAL -->
                        <div class="card p-4 text-white w-100 shadow card-modalidad-parttime">
                            <div class="row align-items-center mb-3">
                                <div class="col-8">
                                    <h3 class="h4 fw-bold mb-0 text-accent-cyan">Part-Time | Tiempo Parcial</h3>
                                </div>
                                <div class="col-4 text-end">
                                    <span class="fs-2 fw-bold text-accent-cyan">1800€</span>
                                </div>
                            </div>

                            <p class="text-light mb-4 modalidad-subtexto">
                                ¿Quieres compaginar el bootcamp con tu trabajo o estudios?<br>
                                Descubre la modalidad Part-Time, disponible en aula virtual o híbrido.
                            </p>

                            <div class="row text-start g-2">
                                <!-- Columna 1: Duración -->
                                <div class="col-4 col-sm-3">
                                    <span class="d-block small mb-1 modalidad-etiqueta">Duración</span>
                                    <span class="d-block">450 horas</span>
                                    <span class="d-block">6 meses</span>
                                </div>

                                <!-- Columna 2: Horario -->
                                <div class="col-8 col-sm-6">
                                    <span class="d-block small mb-1 modalidad-etiqueta">Horario</span>
                                    <span class="d-block">Martes y Jueves de 18:00 a 22:00</span>
                                    <span class="d-block">Sábados de 9:00 a 14:00</span>
                                </div>

                                <!-- Columna 3: Próxima convocatoria -->
                                <div class="col-12 col-sm-3 mt-3 mt-sm-0">
                                    <span class="d-block small mb-1 modalidad-etiqueta">Próxima convocatoria</span>
                                    <span class="d-block">Noviembre</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- ========== FIN COLUMNA DERECHA ========== -->

                </div>
            </section>
            <!-- ========== End BLOQUE ========== -->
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