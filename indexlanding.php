<!doctype html>
<html lang="es" data-bs-theme="light">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Landing Page | Bootcamp Programación y Desarrollo Web Full Stack</title>

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />

        <!-- Bootstrap Icons -->
        <link
            rel="stylesheet"
            href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        />

        <style>
            :root {
                --color-primary: #5B2C6F;
                --color-primary-hover: #462056;
                --color-secondary: #FADBD8;
                --color-accent: #10d5d5;
            }

            html,
            body {
                min-height: 100vh;
                margin: 0;
            }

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

            .landing-hero-bg {
                min-height: calc(100vh - 56px);
                background-image: url("img/fondoazul.jpg");
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
                background-color: #0b2a6f;
            }

            .landing-kicker {
                color: var(--color-accent);
            }

            .landing-meta-item svg {
                flex-shrink: 0;
                fill: var(--color-accent);
            }

            .landing-meta-item span {
                font-size: 1rem;
            }

            .landing-form-card {
                background-color: rgba(255, 255, 255, 0.18);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.4) !important;
                color: #ffffff;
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

                    <a class="nav-link active d-flex align-items-center gap-2" href="indexlanding.php" aria-current="page">
                        <i class="bi bi-house-door" aria-hidden="true"></i>
                        <span>Home</span>
                    </a>

                    <a class="nav-link d-flex align-items-center gap-2" href="descripcion.php">
                        <i class="bi bi-file-text" aria-hidden="true"></i>
                        <span>Descripción</span>
                    </a>

                    <a class="nav-link d-flex align-items-center gap-2" href="preguntas.php">
                        <i class="bi bi-question-circle" aria-hidden="true"></i>
                        <span>Preguntas frecuentes</span>
                    </a>

                </div>
            </nav>
        </header>

        <main class="flex-grow-1 d-flex">

            <!-- ========== BLOQUE PRINCIPAL A PANTALLA COMPLETA ========== -->
            <section class="container-fluid landing-hero-bg d-flex align-items-center py-4 py-lg-5">
                <div class="container">
                    <div class="row justify-content-center align-items-center g-4 g-lg-5">

                        <!-- ========== COLUMNA IZQUIERDA ========== -->
                        <div class="col-12 col-lg-6 text-white">
                            <h3 class="h5 fw-bold text-uppercase mb-3 landing-kicker">BOOTCAMP EN</h3>
                            <h1 class="display-6 fw-bold text-white mb-4">
                                Programación y desarrollo web<br>Full Stack
                            </h1>

                            <div class="d-flex align-items-center flex-wrap gap-4 mt-3">

                                <!-- 1. Modalidad -->
                                <div class="d-flex align-items-center gap-2 landing-meta-item">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="bi bi-journal-bookmark-fill" viewBox="0 0 16 16" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M6 1h6v7a.5.5 0 0 1-.757.429L9 7.083 6.757 8.43A.5.5 0 0 1 6 8z"/>
                                        <path d="M3 0h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-1h1v1a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v1H1V2a2 2 0 0 1 2-2"/>
                                        <path d="M1 5v-.5a.5.5 0 0 1 1 0V5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0V8h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0v.5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1z"/>
                                    </svg>
                                    <span>Aula virtual / Híbrido</span>
                                </div>

                                <!-- 2. Precio -->
                                <div class="d-flex align-items-center gap-2 landing-meta-item">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="bi bi-cash" viewBox="0 0 16 16" aria-hidden="true">
                                        <path d="M8 10a2 2 0 1 0 0-4 2 2 0 0 0 0 4"/>
                                        <path d="M0 4a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H1a1 1 0 0 1-1-1zm3 0a2 2 0 0 1-2 2v4a2 2 0 0 1 2 2h10a2 2 0 0 1 2-2V6a2 2 0 0 1-2-2z"/>
                                    </svg>
                                    <span>1800€</span>
                                </div>

                                <!-- 3. Duración -->
                                <div class="d-flex align-items-center gap-2 landing-meta-item">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="bi bi-stopwatch" viewBox="0 0 16 16" aria-hidden="true">
                                        <path d="M8.5 5.6a.5.5 0 1 0-1 0v2.9h-3a.5.5 0 0 0 0 1H8a.5.5 0 0 0 .5-.5z"/>
                                        <path d="M6.5 1A.5.5 0 0 1 7 .5h2a.5.5 0 0 1 0 1v.57c1.36.196 2.594.78 3.584 1.64l.012-.013.354-.354-.354-.353a.5.5 0 0 1 .707-.708l1.414 1.415a.5.5 0 1 1-.707.707l-.353-.354-.354.354-.013.012A7 7 0 1 1 7 2.071V1.5a.5.5 0 0 1-.5-.5M8 3a6 6 0 1 0 .001 12A6 6 0 0 0 8 3"/>
                                    </svg>
                                    <span>450 horas</span>
                                </div>

                                <!-- 4. Fecha de inicio -->
                                <div class="d-flex align-items-center gap-2 landing-meta-item">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="bi bi-calendar" viewBox="0 0 16 16" aria-hidden="true">
                                        <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z"/>
                                    </svg>
                                    <span>Noviembre</span>
                                </div>

                            </div>
                        </div> <!-- ========== FIN COLUMNA IZQUIERDA ========== -->

                        <!-- ========== COLUMNA DERECHA DEL FORMULARIO ========== -->
                        <div class="col-12 col-lg-6">
                            <div class="card rounded-4 shadow-lg landing-form-card">
                                <div class="card-body p-4">
                                    <h4 class="card-title text-center fw-bold mb-4">¿Quieres saber más?</h4>

                                    <form action="" method="POST">
                                        <!-- Nombre -->
                                        <div class="mb-3">
                                            <label for="campo-nombre" class="visually-hidden">Nombre</label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                name="nombre"
                                                id="campo-nombre"
                                                placeholder="Nombre*"
                                                required
                                            />
                                        </div>

                                        <!-- Apellidos -->
                                        <div class="mb-3">
                                            <label for="campo-apellidos" class="visually-hidden">Apellidos</label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                name="apellidos"
                                                id="campo-apellidos"
                                                placeholder="Apellidos*"
                                                required
                                            />
                                        </div>

                                        <!-- Email -->
                                        <div class="mb-3">
                                            <label for="campo-email" class="visually-hidden">Email</label>
                                            <input
                                                type="email"
                                                class="form-control"
                                                name="email"
                                                id="campo-email"
                                                placeholder="Email*"
                                                required
                                            />
                                        </div>

                                        <!-- Número de teléfono -->
                                        <div class="mb-3">
                                            <label for="campo-telefono" class="form-label">Número de teléfono</label>
                                            <input
                                                type="tel"
                                                class="form-control"
                                                name="telefono"
                                                id="campo-telefono"
                                                placeholder="Ej. 600 000 000"
                                            />
                                        </div>

                                        <!-- Modalidad -->
                                        <div class="mb-3">
                                            <label for="campo-modalidad" class="visually-hidden">¿Qué modalidad te interesa?</label>
                                            <select class="form-select form-select-lg" name="modalidad" id="campo-modalidad">
                                                <option value="" selected disabled>¿Qué modalidad te interesa?*</option>
                                                <option value="Presencial">Presencial</option>
                                                <option value="A Distancia">A Distancia</option>
                                                <option value="Desconocida">Desconocida</option>
                                            </select>
                                        </div>

                                        <!-- Mensaje -->
                                        <div class="mb-3">
                                            <label for="campo-mensaje" class="visually-hidden">Mensaje</label>
                                            <textarea
                                                class="form-control"
                                                name="mensaje"
                                                id="campo-mensaje"
                                                rows="3"
                                                placeholder="Mensaje"
                                            ></textarea>
                                        </div>

                                        <!-- Checks legales -->
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" value="1" id="check-info" name="recibir_info" />
                                            <label class="form-check-label small" for="check-info">
                                                Acepto recibir información de ID Digital School sobre promociones, eventos y otras actividades de interés
                                            </label>
                                        </div>

                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" value="1" id="check-datos" name="acepto" required />
                                            <label class="form-check-label small" for="check-datos">
                                                Acepto que ID Digital School almacene y procese mis datos personales.
                                            </label>
                                        </div>

                                        <p class="small mb-4 lh-sm">
                                            De conformidad con la Ley de Protección de Datos Personales y Garantía de los Derechos Digitales y del Reglamento General sobre Protección de Datos de Carácter Personal, le informamos que la información enviada podrá ser objeto de un tratamiento de datos responsabilidad de ID Digital School (IBERANÁLISIS, S.L.) cuya finalidad es atender la petición realizada. Política De Privacidad.
                                        </p>

                                        <button class="btn btn-primary px-4" type="submit">Enviar</button>
                                    </form>
                                </div>
                            </div>
                        </div> <!-- ========== FIN COLUMNA DERECHA DEL FORMULARIO ========== -->

                    </div>
                </div>
            </section>
            <!-- ========== FIN BLOQUE PRINCIPAL ========== -->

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
